<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../includes/conexion.php');

$barberia_id = $_GET['barberia_id'] ?? 0;

$stmt = $conn->prepare("
    SELECT b.id, u.nombre
    FROM barberos b
    JOIN usuarios u ON b.usuario_id = u.id
    WHERE b.barberia_id = ?
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();

$res = $stmt->get_result();

$barberos = [];

while($row = $res->fetch_assoc()){
    $barberos[] = $row;
}

echo json_encode($barberos);