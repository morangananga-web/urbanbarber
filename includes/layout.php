<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>UrbanBarber</title>

<style>
body{
    margin:0;
    font-family:sans-serif;
    background:#020617;
    color:white;
}

/* NAVBAR */
.navbar{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:70px;
    background:#020617;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.5);
    z-index:1000;
}

.logo{
    font-weight:bold;
    font-size:18px;
}

/* BOTON MENU */
.menu-btn{
    font-size:22px;
    cursor:pointer;
    display:none;
}

/* SIDEBAR */
.sidebar{
    position:fixed;
    top:70px;
    left:0;
    width:240px;
    height:100%;
    background:#020617;
    padding-top:20px;
    transition:.3s;
    z-index:999;
}

.sidebar a{
    display:block;
    padding:15px 20px;
    color:white;
    text-decoration:none;
    transition:.3s;
}

.sidebar a:hover{
    background:#0f172a;
}

/* CONTENIDO */
.main{
    margin-left:240px;
    padding:90px 20px 20px;
    transition:.3s;
}

/* COLAPSADO */
.sidebar.collapsed{
    left:-240px;
}

.main.full{
    margin-left:0;
}

/* MOBILE */
@media(max-width:900px){
    .menu-btn{
        display:block;
    }

    .sidebar{
        left:-240px;
    }

    .sidebar.active{
        left:0;
    }

    .main{
        margin-left:0;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="menu-btn" onclick="toggleMenu()">☰</div>
    <div class="logo">💈 UrbanBarber</div>
</div>

<!-- SIDEBAR -->
<div id="sidebar" class="sidebar">
<?php
$rol = $_SESSION['rol'] ?? '';

if($rol === 'admin'){
    echo '<a href="/urbanbarber/app/views/admin/dashboard.php">📊 Dashboard</a>';
    echo '<a href="/urbanbarber/app/views/admin/usuarios.php">👤 Usuarios</a>';
}

if($rol === 'barbero'){
    echo '<a href="/urbanbarber/app/views/barbero/dashboard.php">💈 Panel</a>';
    echo '<a href="/urbanbarber/app/views/barbero/servicios.php">✂️ Servicios</a>';
    echo '<a href="/urbanbarber/app/views/barbero/horarios.php">⏰ Horarios</a>';
}

if($rol === 'cliente'){
    echo '<a href="/urbanbarber/app/views/cliente/dashboard.php">🏠 Inicio</a>';
}
?>
</div>

<!-- CONTENIDO -->
<div id="main" class="main">