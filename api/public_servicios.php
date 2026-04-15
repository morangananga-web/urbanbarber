<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../includes/conexion.php');

$barberia_id = $_GET['barberia_id'] ?? 0;

$stmt = $conn->prepare("
    SELECT s.id, s.nombre, s.precio
    FROM servicios s
    JOIN barberos b ON s.barbero_id = b.id
    WHERE b.barberia_id = ?
    GROUP BY s.id
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();

$res = $stmt->get_result();

$servicios = [];

while($row = $res->fetch_assoc()){
    $servicios[] = $row;
}

echo json_encode($servicios);