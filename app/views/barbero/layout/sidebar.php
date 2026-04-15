<?php
require_once(__DIR__ . '/../../../../includes/conexion.php');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$base_url = '/urbanbarber/app/views/barbero/';
$logout_url = '/urbanbarber/logout.php';

$nombre = $_SESSION['nombre'] ?? 'Usuario';
$id_usuario = $_SESSION['usuario_id'] ?? 0;
$rol = $_SESSION['rol'] ?? 'staff';

/* BARBERÍA */
$stmt = $conn->prepare("
    SELECT b.barberia_id, ba.nombre 
    FROM barberos b
    JOIN barberias ba ON ba.id = b.barberia_id
    WHERE b.usuario_id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$res = $stmt->get_result();

$barberia_id = null;
$nombre_barberia = null;

if($row = $res->fetch_assoc()){
    $barberia_id = $row['barberia_id'];
    $nombre_barberia = $row['nombre'];
    $_SESSION['barberia_id'] = $barberia_id;
}

function esAdmin($rol){
    return in_array($rol, ['owner','chain_owner','super_admin']);
}
?>

<style>
*{box-sizing:border-box;}

body{
    margin:0;
    font-family:system-ui;
    overflow-x:hidden;
}

/* SIDEBAR */
.sidebar{
    width:260px;
    height:100vh;
    position:fixed;
    top:0;
    left:0;
    background:linear-gradient(180deg,#0f172a,#111827);
    color:#fff;
    padding:18px;
    overflow-y:auto;
    z-index:2000;
    transition:transform .25s ease;
}

.sidebar h2{
    font-size:16px;
    margin-bottom:16px;
    color:#3b82f6;
}

/* PROFILE */
.profile{
    background:#0b1220;
    padding:12px;
    border-radius:12px;
    font-size:13px;
    text-align:center;
    margin-bottom:15px;
    color:#cbd5f5;
}

/* BOTÓN UBICACIÓN (NUEVO PRO) */
.btn-ubi{
    margin-top:10px;
    width:100%;
    padding:10px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#000;
    font-weight:700;
    cursor:pointer;
    transition:.2s;
}

.btn-ubi:hover{
    transform:scale(1.03);
    filter:brightness(1.05);
}

/* LINKS */
.sidebar a{
    display:flex;
    align-items:center;
    gap:8px;
    padding:11px 12px;
    margin-bottom:6px;
    border-radius:10px;
    text-decoration:none;
    color:#cbd5f5;
    font-size:14px;
    transition:.2s;
}

.sidebar a:hover{
    background:#1f2937;
    color:#fff;
}

.sidebar a.active{
    background:#22c55e;
    color:#000;
    font-weight:600;
}

/* TOGGLE */
.toggle-btn{
    display:none;
    position:fixed;
    top:12px;
    left:12px;
    z-index:3000;
    background:#3b82f6;
    color:#fff;
    border:none;
    padding:10px 12px;
    border-radius:10px;
    cursor:pointer;
}

/* OVERLAY */
.overlay{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.55);
    z-index:1500;
}

/* MOBILE */
@media(max-width:768px){
    .toggle-btn{display:block;}

    .sidebar{
        transform:translateX(-100%);
    }

    .sidebar.show{
        transform:translateX(0);
    }

    .overlay.show{
        display:block;
    }
}
</style>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>
<div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

<div class="sidebar" id="sidebar">

    <h2>💈 UrbanBarber</h2>

    <div class="profile">
        👤 <?= htmlspecialchars($nombre) ?><br>
        🏪 <?= htmlspecialchars($nombre_barberia ?? 'Sin barbería') ?>

        <?php if($barberia_id): ?>
            <button class="btn-ubi" onclick="guardarUbicacion()">
                📍 Usar mi ubicación
            </button>
        <?php endif; ?>
    </div>

    <!-- DASHBOARD -->
    <a href="<?= $base_url ?>dashboard.php"
       class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
       🏠 Dashboard
    </a>

    <?php if(esAdmin($rol)): ?>

        <a href="<?= $base_url ?>mi_barberia.php">🏪 Mi Barbería</a>

        <?php if($barberia_id): ?>
        <a href="<?= $base_url ?>gestionar_barberos.php">
            🧠 Gestionar Barberos
        </a>
        <?php endif; ?>

        <a href="<?= $base_url ?>servicios.php">✂️ Servicios</a>
        <a href="<?= $base_url ?>horarios.php">⏰ Horarios</a>
        <a href="<?= $base_url ?>clientes.php">👤 Clientes</a>
        <a href="<?= $base_url ?>promociones.php">🎁 Promos</a>

    <?php endif; ?>

    <?php if($rol === 'staff'): ?>
        <a href="<?= $base_url ?>agenda.php">📅 Agenda</a>
        <a href="<?= $base_url ?>turnos.php">📋 Turnos</a>
    <?php endif; ?>

    <a href="<?= $logout_url ?>">🚪 Salir</a>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('overlay').classList.toggle('show');
}

/* 🔥 UBICACIÓN (PRODUCCIÓN) */
function guardarUbicacion(){

    if(!navigator.geolocation){
        alert("Geolocalización no soportada");
        return;
    }

    navigator.geolocation.getCurrentPosition(async (pos)=>{

        const res = await fetch('/urbanbarber/app/views/barbero/guardar_ubicacion.php', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:`lat=${pos.coords.latitude}&lng=${pos.coords.longitude}`
        });

        const data = await res.json();

        if(data.success){
            alert("📍 Ubicación guardada correctamente");
        }else{
            alert("Error al guardar ubicación");
        }

    });
}
</script>