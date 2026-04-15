<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once(__DIR__ . '/conexion.php');

$nombre = $_SESSION['nombre'] ?? 'Usuario';
$rol = $_SESSION['rol'] ?? '';
?>

<!-- 🔝 NAVBAR -->
<div class="navbar">

    <div class="left">
        <button class="menu-btn" onclick="toggleSidebar()">☰</button>
        <span class="brand">💈 UrbanBarber</span>
    </div>

    <div class="right">
        <div class="user">
            <div class="avatar"><?= strtoupper(substr($nombre,0,1)) ?></div>
            <div class="user-info">
                <span><?= htmlspecialchars($nombre) ?></span>
                <small class="role role-<?= $rol ?>"><?= $rol ?></small>
            </div>
        </div>
        <a href="/urbanbarber/logout.php" class="logout">Salir</a>
    </div>

</div>

<!-- 📦 SIDEBAR -->
<div id="sidebar" class="sidebar">

    <div class="logo">UrbanBarber</div>

    <?php if($rol == 'admin'): ?>
        <a href="/urbanbarber/app/views/admin/dashboard.php">📊 Dashboard</a>
        <a href="/urbanbarber/app/views/admin/usuarios.php">👥 Usuarios</a>
        <a href="/urbanbarber/app/views/admin/barberias.php">🏪 Barberías</a>
        <a href="/urbanbarber/app/views/admin/turnos.php">📅 Turnos</a>
        <a href="/urbanbarber/app/views/admin/ganancias.php">💰 Ganancias</a>

    <?php elseif($rol == 'barbero'): ?>
        <a href="/urbanbarber/app/views/barbero/dashboard.php">📊 Dashboard</a>
        <a href="/urbanbarber/app/views/barbero/servicios.php">✂️ Servicios</a>
        <a href="/urbanbarber/app/views/barbero/horarios.php">⏰ Horarios</a>
        <a href="/urbanbarber/app/views/barbero/turnos.php">📅 Turnos</a>

    <?php elseif($rol == 'cliente'): ?>
        <a href="/urbanbarber/app/views/cliente/dashboard.php">🏠 Inicio</a>
        <a href="/urbanbarber/app/views/cliente/reservar.php">📅 Reservar</a>
        <a href="/urbanbarber/app/views/cliente/mis_turnos.php">📖 Mis turnos</a>
    <?php endif; ?>

</div>

<style>

/* BASE */
body{
    margin:0;
    font-family:sans-serif;
    background:#020617;
    color:white;
}

/* 🔝 NAVBAR PRO */
.navbar{
    position:fixed;
    top:0;
    left:260px;
    width:calc(100% - 260px);
    height:70px;
    background:#020617;
    border-bottom:1px solid #0f172a;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 20px;
    box-sizing:border-box;
    z-index:1000;
}

/* LEFT */
.left{
    display:flex;
    align-items:center;
    gap:15px;
}

.brand{
    font-weight:bold;
}

/* RIGHT */
.right{
    display:flex;
    align-items:center;
    gap:15px;
}

/* USER */
.user{
    display:flex;
    align-items:center;
    gap:10px;
}

.avatar{
    width:35px;
    height:35px;
    border-radius:50%;
    background:#22c55e;
    display:flex;
    align-items:center;
    justify-content:center;
    font-weight:bold;
}

.user-info{
    display:flex;
    flex-direction:column;
    font-size:13px;
}

/* ROLES */
.role-admin{color:#facc15;}
.role-barbero{color:#22c55e;}
.role-cliente{color:#3b82f6;}

/* LOGOUT */
.logout{
    background:#ef4444;
    padding:8px 12px;
    border-radius:8px;
    text-decoration:none;
    color:white;
}

/* 📦 SIDEBAR PRO */
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:260px;
    height:100vh;
    background:#020617;
    border-right:1px solid #0f172a;
    padding:20px;
    box-sizing:border-box;
}

.sidebar .logo{
    font-size:18px;
    font-weight:bold;
    margin-bottom:20px;
    color:#22c55e;
}

.sidebar a{
    display:block;
    padding:10px;
    margin-bottom:8px;
    border-radius:8px;
    text-decoration:none;
    color:#cbd5f5;
}

.sidebar a:hover{
    background:#0f172a;
}

/* 🍔 MOBILE */
.menu-btn{
    display:none;
    background:#22c55e;
    border:none;
    padding:8px 10px;
    border-radius:6px;
    cursor:pointer;
}

@media(max-width:768px){

    .navbar{
        left:0;
        width:100%;
    }

    .sidebar{
        transform:translateX(-100%);
        transition:0.3s;
        z-index:1100;
    }

    .sidebar.active{
        transform:translateX(0);
    }

    .menu-btn{
        display:block;
    }
}

</style>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("active");
}
</script>