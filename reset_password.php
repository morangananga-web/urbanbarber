<?php
require_once(__DIR__ . "/includes/conexion.php");

$token = $_GET["token"] ?? "";
$email = $_GET["email"] ?? "";

// Validaciones básicas
if(!$token || !$email){
    die("Link inválido");
}

// Buscar token válido
$stmt = $conn->prepare("
    SELECT * FROM password_resets 
    WHERE email=? AND expiracion > NOW()
    LIMIT 1
");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

$valido = false;

if($res->num_rows > 0){
    $data = $res->fetch_assoc();

    // 🔐 Verificar token con hash
    if(password_verify($token, $data["token_hash"])){
        $valido = true;
    }
}

if(!$valido){
    die("Link inválido o expirado");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nueva contraseña - UrbanBarber</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:linear-gradient(135deg,#020617,#0f172a);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    color:white;
}

.container{
    width:100%;
    max-width:380px;
    background:rgba(30,41,59,0.9);
    padding:35px;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,0.6);
    text-align:center;
}

input{
    width:100%;
    padding:13px;
    margin-bottom:15px;
    border:none;
    border-radius:12px;
    background:#020617;
    color:white;
}

button{
    width:100%;
    padding:13px;
    background:#22c55e;
    border:none;
    border-radius:12px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}

.msg{
    margin-bottom:15px;
    padding:10px;
    border-radius:10px;
    display:none;
}

.error{background:#ef4444;}
.success{background:#22c55e;}
</style>
</head>

<body>

<div class="container">

    <h2>🔐 Nueva contraseña</h2>

    <div id="msg" class="msg"></div>

    <form id="form">
        <input type="hidden" name="email" value="<?= htmlspecialchars($email) ?>">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <input type="password" name="password" placeholder="Nueva contraseña" required>
        <button type="submit">Guardar contraseña</button>
    </form>

</div>

<script>
const form = document.getElementById("form");
const msg = document.getElementById("msg");

form.addEventListener("submit", async (e)=>{
    e.preventDefault();

    const formData = new FormData(form);

    try{
        const res = await fetch("guardar_password.php",{
            method:"POST",
            body:formData
        });

        const text = await res.text();

        msg.className = "msg success";
        msg.innerHTML = "✅ Contraseña actualizada";
        msg.style.display = "block";

        setTimeout(()=>{
            window.location.href = "login.php";
        },1500);

    }catch{
        msg.className = "msg error";
        msg.innerHTML = "❌ Error";
        msg.style.display = "block";
    }
});
</script>

</body>
</html>