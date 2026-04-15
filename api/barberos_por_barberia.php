<?php
require_once(__DIR__ . '/../includes/conexion.php');

header('Content-Type: application/json');

$barberia_id = (int)($_GET['id'] ?? 0);

if(!$barberia_id){
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("
    SELECT b.id, u.nombre
    FROM barberos b
    JOIN usuarios u ON b.usuario_id = u.id
    WHERE b.barberia_id = ?
");

$stmt->bind_param("i",$barberia_id);
$stmt->execute();

$res = $stmt->get_result();

$data = [];

while($r = $res->fetch_assoc()){
    $data[] = $r;
}

echo json_encode($data);