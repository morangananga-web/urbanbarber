<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

requireRole(['owner','chain_owner','super_admin']);

$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* =========================
   BARBEROS
========================= */
$stmt = $conn->prepare("
    SELECT 
        b.id,
        u.nombre
    FROM barberos b
    INNER JOIN usuarios u ON u.id = b.usuario_id
    WHERE b.barberia_id = ?
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$res = $stmt->get_result();

$barberos = [];
while($row = $res->fetch_assoc()){
    $barberos[] = $row;
}

/* =========================
   CREAR SERVICIO
========================= */
if(($_POST['tipo'] ?? '') === "crear"){

    header('Content-Type: application/json');

    $nombre = trim($_POST['nombre']);
    $precio = (float) $_POST['precio'];
    $scope  = $_POST['scope'] ?? 'global';

    if(!$nombre || $precio <= 0){
        echo json_encode([
            "success"=>false,
            "message"=>"Datos inválidos"
        ]);
        exit;
    }

    if($scope === "global"){

        $stmt = $conn->prepare("
            INSERT INTO servicios (barbero_id, barberia_id, nombre, precio)
            VALUES (NULL, ?, ?, ?)
        ");
        $stmt->bind_param("isd", $barberia_id, $nombre, $precio);

    } else {

        $barbero_id = (int)($_POST['barbero_id'] ?? 0);

        $stmt = $conn->prepare("
            INSERT INTO servicios (barbero_id, barberia_id, nombre, precio)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->bind_param("iisd", $barbero_id, $barberia_id, $nombre, $precio);
    }

    $stmt->execute();

    echo json_encode([
        "success"=>true,
        "message"=>"Servicio creado correctamente"
    ]);
    exit;
}

/* =========================
   ELIMINAR
========================= */
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];

    $stmt = $conn->prepare("
        DELETE FROM servicios 
        WHERE id=? AND barberia_id=?
    ");
    $stmt->bind_param("ii",$id,$barberia_id);
    $stmt->execute();

    echo json_encode(["success"=>true]);
    exit;
}

/* =========================
   LISTADO
========================= */
$stmt = $conn->prepare("
    SELECT s.*, b.nombre AS barbero_nombre
    FROM servicios s
    LEFT JOIN barberos b ON s.barbero_id = b.id
    WHERE s.barberia_id=?
    ORDER BY s.id DESC
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$servicios = $stmt->get_result();

ob_start();
?>

<!-- HEADER -->
<div class="header">
    <h2>✂️ Servicios</h2>
    <p>Gestión profesional de servicios de tu barbería</p>
</div>

<!-- FORM -->
<div class="card form">

    <h3>➕ Crear servicio</h3>

    <form id="formServicio">

        <input type="hidden" name="tipo" value="crear">

        <div class="field">
            <label>Nombre</label>
            <input type="text" name="nombre" required>
        </div>

        <div class="field">
            <label>Precio</label>
            <input type="number" name="precio" required>
        </div>

        <div class="type-grid">

            <label class="type-card">
                <input type="radio" name="scope" value="global" checked>
                🌍 Global<br>
                <small>Toda la barbería</small>
            </label>

            <label class="type-card">
                <input type="radio" name="scope" value="personal">
                👤 Por barbero<br>
                <small>Asignado a profesional</small>
            </label>

        </div>

        <div id="barberoBox" class="field hidden">
            <label>Seleccionar barbero</label>

            <select name="barbero_id">
                <?php if(count($barberos)==0): ?>
                    <option>No hay barberos</option>
                <?php endif; ?>

                <?php foreach($barberos as $b): ?>
                    <option value="<?= $b['id'] ?>">
                        <?= htmlspecialchars($b['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button class="btn" type="submit">💾 Crear servicio</button>

    </form>
</div>

<!-- LISTADO -->
<h3 class="title">Servicios activos</h3>

<div class="grid">

<?php while($s=$servicios->fetch_assoc()): ?>
<div class="card item">

    <div class="top">
        <strong><?= htmlspecialchars($s['nombre']) ?></strong>
        <button onclick="del(<?= $s['id'] ?>)">✕</button>
    </div>

    <div class="price">
        $<?= number_format($s['precio'],0,',','.') ?>
    </div>

    <div class="tag">

        <?php
        if(!empty($s['barbero_id']) && !empty($s['barbero_nombre'])){
            echo '👤 ' . htmlspecialchars($s['barbero_nombre']);
        } else {
            echo '🌍 Global';
        }
        ?>

    </div>

</div>
<?php endwhile; ?>

</div>

<!-- CHECK OVERLAY -->
<div id="checkOverlay" class="check-overlay">
    <div class="check-box">
        <div class="check-circle">✔</div>
        <div class="check-text" id="checkText">Servicio creado</div>
    </div>
</div>

<style>

.header p{ color:#94a3b8; font-size:13px; }

.card{
    background:#1e293b;
    padding:18px;
    border-radius:16px;
    color:white;
}

.form{
    max-width:450px;
    margin-bottom:20px;
}

.field{
    display:flex;
    flex-direction:column;
    margin-bottom:12px;
}

label{
    font-size:12px;
    color:#94a3b8;
    margin-bottom:5px;
}

input,select{
    padding:10px;
    border-radius:10px;
    border:none;
    background:#0f172a;
    color:white;
}

.btn{
    width:100%;
    padding:10px;
    border:none;
    border-radius:10px;
    background:#22c55e;
    color:black;
    font-weight:bold;
    cursor:pointer;
}

.type-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:10px;
    margin-bottom:10px;
}

.type-card{
    background:#0f172a;
    padding:10px;
    border-radius:10px;
    cursor:pointer;
    font-size:13px;
}

.hidden{display:none}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:15px;
}

.item:hover{ transform:translateY(-2px); }

.top{
    display:flex;
    justify-content:space-between;
}

.price{ color:#94a3b8; }

.tag{ font-size:12px; color:#cbd5f5; }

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
}

.check-text{
    margin-top:18px;
    font-size:18px;
    font-weight:600;
    color:white;
}

</style>

<script>

const radios = document.querySelectorAll('input[name="scope"]');
const box = document.getElementById('barberoBox');

radios.forEach(r=>{
    r.addEventListener('change', ()=>{
        box.classList.toggle('hidden',
            document.querySelector('input[name="scope"]:checked').value !== 'personal'
        );
    });
});

formServicio.onsubmit = async e=>{
e.preventDefault();

let r = await fetch(window.location.href, {
    method:'POST',
    body:new FormData(formServicio)
});

let d = await r.json();

if(d.success){

document.getElementById("checkText").innerText = d.message;

const overlay = document.getElementById("checkOverlay");
overlay.classList.add("show");

setTimeout(()=>{
overlay.classList.remove("show");
location.reload();
},1500);

}else{
alert(d.message || "Error");
}

};

function del(id){
if(!confirm("Eliminar servicio?")) return;
fetch('?del='+id).then(()=>location.reload());
}

</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>