<?php
session_start();
require_once(__DIR__ . "/../../../includes/conexion.php");

// 🔐 validar sesión
if(!isset($_SESSION["usuario_id"])){
    header("Location: /urbanbarber/login.php");
    exit;
}

$user_id = $_SESSION["usuario_id"];

// obtener paso
$stmt = $conn->prepare("SELECT onboarding_step FROM usuarios WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();

$step = isset($data["onboarding_step"]) ? (int)$data["onboarding_step"] : 0;
$progress = ($step / 4) * 100;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Bienvenido - UrbanBarber</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:#020617;
    color:white;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.container{
    width:100%;
    max-width:600px;
    background:#1e293b;
    padding:40px;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,0.6);
}

.progress{
    height:8px;
    background:#0f172a;
    border-radius:10px;
    margin-bottom:25px;
    overflow:hidden;
}

.progress-bar{
    height:100%;
    background:#22c55e;
    transition:0.4s;
}

.step{
    display:none;
}

.step.active{
    display:block;
}

input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:none;
    border-radius:10px;
    background:#020617;
    color:white;
}

button{
    width:100%;
    padding:12px;
    background:#22c55e;
    border:none;
    border-radius:10px;
    color:white;
    font-weight:bold;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

    <h2>🚀 Configurá tu barbería</h2>

    <div class="progress">
        <div class="progress-bar" style="width: <?php echo $progress; ?>%;"></div>
    </div>

    <!-- PASO 1 -->
    <div class="step <?php echo ($step == 0 ? 'active' : ''); ?>">
        <h3>Nombre de tu barbería</h3>
        <input type="text" id="nombre" placeholder="Ej: Barbería Elite">
        <button onclick="guardarPaso(1)">Continuar</button>
    </div>

    <!-- PASO 2 -->
    <div class="step <?php echo ($step == 1 ? 'active' : ''); ?>">
        <h3>Agregá un servicio</h3>
        <input type="text" id="servicio" placeholder="Corte clásico">
        <input type="number" id="precio" placeholder="Precio">
        <button onclick="guardarPaso(2)">Continuar</button>
    </div>

    <!-- PASO 3 -->
    <div class="step <?php echo ($step == 2 ? 'active' : ''); ?>">
        <h3>Horario</h3>
        <input type="text" id="horario" placeholder="09:00 - 18:00">
        <button onclick="guardarPaso(3)">Continuar</button>
    </div>

    <!-- PASO 4 -->
    <div class="step <?php echo ($step == 3 ? 'active' : ''); ?>">
        <h3>🎉 Todo listo</h3>
        <p>Tu barbería ya está configurada</p>
        <button onclick="finalizar()">Ir al dashboard</button>
    </div>

</div>

<script>
async function guardarPaso(paso){

    await fetch('/urbanbarber/api/onboarding.php',{
        method:'POST',
        headers:{'Content-Type':'application/json'},
        body:JSON.stringify({paso})
    });

    location.reload();
}

function finalizar(){
    window.location.href = "/urbanbarber/app/views/barbero/dashboard.php";
}
</script>

</body>
</html>