<?php
require_once(__DIR__ . '/../../../includes/conexion.php');
require_once(__DIR__ . '/../../../includes/auth_saas.php');

/* 🔐 SOLO SUPER ADMIN */
requireRole(['super_admin']);

/* 📊 MÉTRICAS SAAS */
$total_barberias = $conn->query("SELECT COUNT(*) as t FROM barberias")->fetch_assoc()['t'] ?? 0;
$total_usuarios = $conn->query("SELECT COUNT(*) as t FROM usuarios")->fetch_assoc()['t'] ?? 0;
$total_barberos = $conn->query("SELECT COUNT(*) as t FROM barberos")->fetch_assoc()['t'] ?? 0;
$total_turnos = $conn->query("SELECT COUNT(*) as t FROM turnos")->fetch_assoc()['t'] ?? 0;

/* 💰 INGRESOS GLOBAL */
$ingresos = $conn->query("
    SELECT COALESCE(SUM(precio),0) as total 
    FROM turnos 
    WHERE estado='completado'
")->fetch_assoc()['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Admin Global SaaS</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:#0f172a;
    color:white;
}

.container{padding:30px;}

h1{margin-bottom:20px;}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
}

.card{
    background:#111827;
    padding:20px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.05);
}

.card h2{margin:0;font-size:24px;}
.card small{color:#94a3b8;}

.table{
    width:100%;
    margin-top:30px;
    border-collapse:collapse;
}

.table th,.table td{
    padding:12px;
    border-bottom:1px solid #1f2937;
    text-align:left;
}

.badge{
    padding:5px 10px;
    border-radius:6px;
    font-size:12px;
}

.active{background:#22c55e;color:black;}
.inactive{background:#ef4444;color:white;}

a{color:#60a5fa;text-decoration:none;}
</style>
</head>

<body>

<div class="container">

<h1>🚀 Admin Global SaaS</h1>

<div class="grid">

    <div class="card">
        <h2><?= $total_barberias ?></h2>
        <small>Barberías</small>
    </div>

    <div class="card">
        <h2><?= $total_usuarios ?></h2>
        <small>Usuarios</small>
    </div>

    <div class="card">
        <h2><?= $total_barberos ?></h2>
        <small>Barberos</small>
    </div>

    <div class="card">
        <h2>$<?= number_format($ingresos,0,',','.') ?></h2>
        <small>Ingresos globales</small>
    </div>

</div>

<h2 style="margin-top:40px;">🏪 Barberías del sistema</h2>

<table class="table">
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php
$barberias = $conn->query("SELECT * FROM barberias ORDER BY id DESC");

while($b = $barberias->fetch_assoc()):
?>
<tr>
    <td><?= $b['id'] ?></td>
    <td><?= htmlspecialchars($b['nombre']) ?></td>

    <td>
        <span class="badge active">activa</span>
    </td>

    <td>
        <a href="/urbanbarber/app/views/admin_global/ver_barberia.php?id=<?= $b['id'] ?>">
            Ver
        </a>
    </td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>