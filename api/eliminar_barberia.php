<?php
require_once('../includes/conexion.php');

$id = $_GET['id'];

// 🔥 1. borrar turnos relacionados a servicios de esa barbería
$conn->query("
DELETE t FROM turnos t
JOIN servicios s ON t.servicio_id = s.id
WHERE s.barberia_id = $id
");

// 🔥 2. borrar servicios
$conn->query("DELETE FROM servicios WHERE barberia_id = $id");

// 🔥 3. borrar barbería
$conn->query("DELETE FROM barberias WHERE id = $id");

header("Location: ../app/views/admin/barberias.php");
exit;