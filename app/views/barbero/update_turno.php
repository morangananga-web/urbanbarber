<?php
require_once(__DIR__ . '/../../../includes/conexion.php');
require_once(__DIR__ . '/../../../includes/auth.php');

requireRole('barbero');

$id = $_POST['id'];
$estado = $_POST['estado'];

$stmt = $conn->prepare("UPDATE turnos SET estado=? WHERE id=?");
$stmt->bind_param("si", $estado, $id);
$stmt->execute();