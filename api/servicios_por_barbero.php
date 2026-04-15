<?php
require_once(__DIR__ . '/../includes/conexion.php');

header('Content-Type: application/json');

$barbero_id = (int)($_GET['id'] ?? 0);

if(!$barbero_id){
    echo json_encode([]);
    exit;
}

/* 🔥 SERVICIOS REALES DEL BARBERO */
$stmt = $conn->prepare("
    SELECT id, nombre, precio
    FROM servicios
    WHERE barbero_id = ?
");

$stmt->bind_param("i",$barbero_id);
$stmt->execute();

$res = $stmt->get_result();

$servicios = [];

while($s = $res->fetch_assoc()){
    $servicios[] = $s;
}

echo json_encode($servicios);