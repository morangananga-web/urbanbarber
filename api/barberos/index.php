<?php

require_once('../../includes/conexion.php');

header('Content-Type: application/json');

$barberia_id = (int)($_GET['barberia_id'] ?? 0);

if (!$barberia_id) {
    echo json_encode([
        "ok" => false,
        "error" => "barberia_id requerido",
        "data" => []
    ]);
    exit;
}

$stmt = $conn->prepare("
SELECT b.id, u.nombre
FROM barberos b
JOIN usuarios u ON u.id = b.usuario_id
WHERE b.barberia_id = ?
");

$stmt->bind_param("i", $barberia_id);
$stmt->execute();

$res = $stmt->get_result();

$data = [];

while ($row = $res->fetch_assoc()) {
    $data[] = [
        "id" => (int)$row['id'],
        "nombre" => $row['nombre'] ?? 'Sin nombre'
    ];
}

echo json_encode([
    "ok" => true,
    "data" => $data
]);