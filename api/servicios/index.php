<?php

header('Content-Type: application/json');
require_once(__DIR__ . '/../../includes/conexion.php');

$barbero_id = (int)($_GET['barbero_id'] ?? 0);

if (!$barbero_id) {
    echo json_encode([
        "ok" => false,
        "error" => "barbero_id requerido",
        "data" => []
    ]);
    exit;
}

/* 🔥 BARBERIA DEL BARBERO */
$stmt = $conn->prepare("SELECT barberia_id FROM barberos WHERE id = ?");
$stmt->bind_param("i", $barbero_id);
$stmt->execute();

$res = $stmt->get_result()->fetch_assoc();

if (!$res) {
    echo json_encode([
        "ok" => false,
        "error" => "Barbero no existe",
        "data" => []
    ]);
    exit;
}

$barberia_id = (int)$res['barberia_id'];

/* 🔥 SERVICIOS */
$query = "
SELECT 
    s.id,
    s.nombre,
    IFNULL(sb.precio_personalizado, s.precio) AS precio
FROM servicios s
LEFT JOIN servicios_barberos sb 
    ON sb.servicio_id = s.id 
    AND sb.barbero_id = ?
WHERE s.barberia_id = ?
";

$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $barbero_id, $barberia_id);
$stmt->execute();

$result = $stmt->get_result();

$servicios = [];

while ($row = $result->fetch_assoc()) {
    $servicios[] = [
        "id" => (int)$row['id'],
        "nombre" => $row['nombre'] ?? 'Sin nombre',
        "precio" => (float)$row['precio']
    ];
}

echo json_encode([
    "ok" => true,
    "data" => $servicios
]);