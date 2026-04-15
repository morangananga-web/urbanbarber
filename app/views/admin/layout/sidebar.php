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
$barberia_session = $_SESSION['barberia_id'] ?? null;

/* 🔥 detectar admin */
function esAdmin($rol){
    return in_array($rol, ['owner','chain_owner','super_admin']);
}

/* 🔥 BARBERÍA REAL */
$barberia_id = null;
$nombre_barberia = null;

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

if($row = $res->fetch_assoc()){
    $barberia_id = $row['barberia_id'];
    $nombre_barberia = $row['nombre'];

    $_SESSION['barberia_id'] = $barberia_id;
}
?>

<style>
.sidebar {
    width: 260px;
    height: 100vh;
    position: fixed;
    background: linear-gradient(180deg,#111827,#0f172a);
    color: white;
    padding: 20px;
    left:0;
    top:0;
    overflow-y:auto;
}

.sidebar h2 {
    margin-bottom: 20px;
    color:#3b82f6;
    font-size:18px;
}

.profile {
    margin-bottom: 20px;
    font-size: 14px;
    background:#0b1220;
    padding:15px;
    border-radius:12px;
    text-align:center;
    border:1px solid rgba(255,255,255,0.05);
}

.profile small{
    display:block;
    margin-top:5px;
    color:#94a3b8;
}

.btn-ubi{
    margin-top:10px;
    width:100%;
    padding:10px;
    border:none;
    border-radius:8px;
    background:#22c55e;
    color:black;
    font-weight:bold;
    cursor:pointer;
}

.btn-ubi:hover{
    background:#16a34a;
}

.sidebar a {
    display: block;
    color: #cbd5f5;
    padding: 12px;
    margin-bottom: 8px;
    border-radius: 8px;
    text-decoration:none;
    transition:0.2s;
    font-size:14px;
}

.sidebar a:hover {
    background: #3b82f6;
    color:white;
}

.sidebar a.active {
    background:#22c55e;
    color:black;
}

/* MOBILE */
.toggle-btn {
    display:none;
    position:fixed;
    top:10px;
    left:10px;
    z-index:1100;
    background:#3b82f6;
    color:white;
    border:none;
    padding:10px;
    border-radius:8px;
}

@media(max-width:768px){
    .sidebar {
        left:-260px;
        transition:0.3s;
    }
    .sidebar.show { left:0; }
    .toggle-btn { display:block; }
}
</style>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<div class="sidebar" id="sidebar">

<h2>💈 UrbanBarber SaaS</h2>

<div class="profile">
👤 <?= htmlspecialchars($nombre) ?><br>

<small>
🏪 <?= htmlspecialchars($nombre_barberia ?? 'Sin barbería') ?>
</small>

<?php if($barberia_id): ?>
<button class="btn-ubi" onclick="guardarUbicacion()">
📍 Usar mi ubicación
</button>
<?php endif; ?>

</div>

<!-- DASHBOARD -->
<a href="<?= $base_url ?>dashboard.php"
class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
🏠 Dashboard</a>

<!-- 🔥 SOLO ADMIN -->
<?php if(esAdmin($rol)): ?>

<a href="<?= $base_url ?>mi_barberia.php"
class="<?= basename($_SERVER['PHP_SELF'])=='mi_barberia.php'?'active':'' ?>">
🏪 Mi Barbería</a>

<?php if($barberia_id): ?>
<a href="<?= $base_url ?>gestionar_barberos.php"
class="<?= basename($_SERVER['PHP_SELF'])=='gestionar_barberos.php'?'active':'' ?>">
🧠 Gestionar Barberos</a>
<?php endif; ?>

<a href="<?= $base_url ?>servicios.php"
class="<?= basename($_SERVER['PHP_SELF'])=='servicios.php'?'active':'' ?>">
✂️ Servicios</a>

<a href="<?= $base_url ?>horarios.php"
class="<?= basename($_SERVER['PHP_SELF'])=='horarios.php'?'active':'' ?>">
⏰ Horarios</a>

<a href="<?= $base_url ?>clientes.php"
class="<?= basename($_SERVER['PHP_SELF'])=='clientes.php'?'active':'' ?>">
👤 Clientes</a>

<a href="<?= $base_url ?>promociones.php"
class="<?= basename($_SERVER['PHP_SELF'])=='promociones.php'?'active':'' ?>">
🎁 Promos</a>

<?php endif; ?>

<!-- 🔥 STAFF (simple) -->
<?php if($rol === 'staff'): ?>

<a href="<?= $base_url ?>agenda.php"
class="<?= basename($_SERVER['PHP_SELF'])=='agenda.php'?'active':'' ?>">
📅 Agenda</a>

<a href="<?= $base_url ?>turnos.php"
class="<?= basename($_SERVER['PHP_SELF'])=='turnos.php'?'active':'' ?>">
📋 Turnos</a>

<?php endif; ?>

<!-- LOGOUT -->
<a href="<?= $logout_url ?>">🚪 Salir</a>

</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('show');
}

function guardarUbicacion(){
    navigator.geolocation.getCurrentPosition(function(pos){
        fetch('/urbanbarber/api/barberos/bloquear_dia.php',{
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:"lat="+pos.coords.latitude+"&lng="+pos.coords.longitude
        }).then(()=>alert("📍 Ubicación guardada"));
    });
}
</script>