<?php
require_once('../includes/conexion.php');

$id = $_GET['id'];

// 🔥 borrar turnos
$conn->query("DELETE FROM turnos WHERE usuario_id = $id");

// 🔥 si es barbero, borrar barbería + servicios
$conn->query("
DELETE t FROM turnos t
JOIN servicios s ON t.servicio_id = s.id
JOIN barberias b ON s.barberia_id = b.id
WHERE b.usuario_id = $id
");

$conn->query("
DELETE FROM servicios 
WHERE barberia_id IN (
    SELECT id FROM barberias WHERE usuario_id = $id
)
");

$conn->query("DELETE FROM barberias WHERE usuario_id = $id");

// 🔥 borrar usuario
$conn->query("DELETE FROM usuarios WHERE id = $id");

header("Location: ../app/views/admin/usuarios.php");
exit;