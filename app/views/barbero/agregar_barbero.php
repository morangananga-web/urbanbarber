<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

requireRole(['owner','chain_owner','super_admin']);

if(!defined('BASE_URL')){
    define('BASE_URL', '/urbanbarber/app/views/barbero/');
}

$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* =========================
   PROCESAR FORM
========================= */
$success = false;
$message = "";

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $nombre   = trim($_POST['nombre']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $telefono = trim($_POST['telefono']);

    if(!$nombre || !$email || !$password || !$telefono){
        $message = "Completa todos los campos";
    } else {

        $check = $conn->prepare("SELECT id FROM usuarios WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();

        if($check->get_result()->num_rows > 0){
            $message = "Email ya registrado";
        } else {

            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $conn->begin_transaction();

            try {

                $stmtUser = $conn->prepare("
                    INSERT INTO usuarios (nombre, email, password, telefono, rol, barberia_id)
                    VALUES (?, ?, ?, ?, 'staff', ?)
                ");
                $stmtUser->bind_param("ssssi",$nombre,$email,$password_hash,$telefono,$barberia_id);
                $stmtUser->execute();

                $usuario_id = $conn->insert_id;

                // 🔥 FIX CLAVE: ahora también guarda el nombre del barbero
                $stmtBarbero = $conn->prepare("
                    INSERT INTO barberos (usuario_id, telefono, barberia_id, nombre)
                    VALUES (?, ?, ?, ?)
                ");
                $stmtBarbero->bind_param("isis",$usuario_id,$telefono,$barberia_id,$nombre);
                $stmtBarbero->execute();

                $conn->commit();

                $success = true;
                $message = "Barbero creado correctamente";

            } catch(Exception $e){
                $conn->rollback();
                $message = "Error al crear barbero";
            }
        }
    }
}

ob_start();
?>

<div class="card">

    <h2>➕ Nuevo Barbero</h2>

    <form method="POST" id="formBarbero">

        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="telefono" placeholder="Teléfono" required>
        <input type="password" name="password" placeholder="Contraseña" required>

        <button class="btn">Guardar barbero</button>

    </form>

</div>

<!-- 🔥 CHECK OVERLAY -->
<div id="checkOverlay" class="check-overlay">
    <div class="check-box">
        <div class="check-circle">✔</div>
        <div class="check-text" id="checkText">Barbero creado</div>
    </div>
</div>

<style>

.card{
max-width:420px;
margin:auto;
background:#1e293b;
padding:20px;
border-radius:16px;
color:white;
}

form{
display:flex;
flex-direction:column;
gap:12px;
margin-top:10px;
}

input{
padding:12px;
border-radius:10px;
border:none;
background:#0f172a;
color:white;
outline:none;
}

.btn{
padding:12px;
border:none;
border-radius:10px;
background:#22c55e;
color:black;
font-weight:bold;
cursor:pointer;
}

/* CHECK */
.check-overlay{
position:fixed;
inset:0;
background:rgba(0,0,0,0.65);
display:flex;
align-items:center;
justify-content:center;
z-index:99999;
opacity:0;
pointer-events:none;
transition:.25s;
backdrop-filter: blur(8px);
}

.check-overlay.show{
opacity:1;
pointer-events:auto;
}

.check-box{
background:#0f172a;
border:1px solid #1f2a44;
padding:45px 55px;
border-radius:22px;
text-align:center;
animation:pop .3s ease;
box-shadow:0 25px 60px rgba(0,0,0,0.6);
}

.check-circle{
width:90px;
height:90px;
border-radius:50%;
background:#22c55e;
display:flex;
align-items:center;
justify-content:center;
margin:auto;
font-size:48px;
color:black;
animation:zoom .3s ease;
}

.check-text{
margin-top:18px;
font-size:18px;
font-weight:600;
color:white;
}

@keyframes pop{ from{transform:scale(.7)} to{transform:scale(1)} }
@keyframes zoom{ from{transform:scale(0)} to{transform:scale(1)} }

</style>

<script>

const success = <?= $success ? 'true' : 'false' ?>;
const message = <?= json_encode($message) ?>;

function showCheck(msg){

document.getElementById("checkText").innerText = msg;

const overlay = document.getElementById("checkOverlay");
overlay.classList.add("show");

setTimeout(()=>{
overlay.classList.remove("show");
window.location.href = "gestionar_barberos.php";
},1800);

}

if(success){
window.addEventListener("load", ()=>{
showCheck(message || "Barbero creado correctamente");
});
}

</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>