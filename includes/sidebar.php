<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

$rol = $_SESSION['rol'] ?? '';
?>

<style>
.sidebar{
    position:fixed;
    top:0;
    left:0;
    width:240px;
    height:100%;
    background:#020617;
    padding-top:80px;
    box-shadow:2px 0 10px rgba(0,0,0,0.5);
    z-index:999;
}

.sidebar a{
    display:block;
    padding:15px 20px;
    color:white;
    text-decoration:none;
    transition:.3s;
    border-left:3px solid transparent;
}

.sidebar a:hover{
    background:#0f172a;
    border-left:3px solid #3b82f6;
}

/* MOBILE */
@media(max-width:900px){
    .sidebar{
        display:none;
    }
}
</style>

<div class="sidebar">

<?php if($rol === 'admin'): ?>
    <a href="/urbanbarber/app/views/admin/dashboard.php">📊 Dashboard</a>
    <a href="/urbanbarber/app/views/admin/usuarios.php">👤 Usuarios</a>
    <a href="/urbanbarber/app/views/admin/barberias.php">🏢 Barberías</a>
    <a href="/urbanbarber/app/views/admin/turnos.php">📅 Turnos</a>
<?php endif; ?>

<?php if($rol === 'barbero'): ?>
    <a href="/urbanbarber/app/views/barbero/dashboard.php">💈 Panel</a>
    <a href="/urbanbarber/app/views/barbero/servicios.php">✂️ Servicios</a>
    <a href="/urbanbarber/app/views/barbero/horarios.php">⏰ Horarios</a>
<?php endif; ?>

<?php if($rol === 'cliente'): ?>
    <a href="/urbanbarber/app/views/cliente/dashboard.php">🏠 Inicio</a>
    <a href="/urbanbarber/app/views/cliente/turnos.php">📅 Mis Turnos</a>
<?php endif; ?>

</div>