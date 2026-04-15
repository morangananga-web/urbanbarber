<?php
require_once(__DIR__ . '/../../../../includes/conexion.php');
session_start();

if(($_SESSION['rol'] ?? '') !== 'admin'){
    header("Location: /urbanbarber/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Usuarios SaaS</title>

<style>
body{
    margin:0;
    font-family:system-ui;
    background:#0f172a;
    color:white;
}

.container{padding:30px;}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:12px;
    border-bottom:1px solid #1f2937;
}

a{color:#60a5fa;text-decoration:none;}
</style>
</head>

<body>

<div class="container">

<h1>👤 Usuarios</h1>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Email</th>
    <th>Rol</th>
</tr>

<?php
$res = $conn->query("SELECT id,nombre,email,rol FROM usuarios ORDER BY id DESC");

while($u = $res->fetch_assoc()):
?>
<tr>
    <td><?= $u['id'] ?></td>
    <td><?= htmlspecialchars($u['nombre']) ?></td>
    <td><?= htmlspecialchars($u['email']) ?></td>
    <td><?= $u['rol'] ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>

</body>
</html>