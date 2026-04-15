<?php
require_once('../includes/conexion.php');
require_once('../includes/auth.php');

$id = $_SESSION['usuario_id'];

$res = $conn->query("
SELECT COUNT(*) as total 
FROM notificaciones 
WHERE usuario_id = $id AND leido = 0
");

echo json_encode($res->fetch_assoc());