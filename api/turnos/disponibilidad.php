<?php

header('Content-Type: application/json');
require_once(__DIR__ . '/../../includes/conexion.php');

$barbero_id  = (int)($_GET['barbero_id'] ?? 0);
$barberia_id = (int)($_GET['barberia_id'] ?? 0);
$fecha       = $_GET['fecha'] ?? '';
$servicio_id = (int)($_GET['servicio_id'] ?? 0);

if (!$barbero_id || !$barberia_id || !$fecha || !$servicio_id) {
    echo json_encode([
        "ok" => false,
        "error" => "faltan datos",
        "horarios" => []
    ]);
    exit;
}

/* 🔥 SERVICIO */
$stmt = $conn->prepare("
SELECT duracion
FROM servicios
WHERE id=? AND barberia_id=?
");
$stmt->bind_param("ii", $servicio_id, $barberia_id);
$stmt->execute();

$servicio = $stmt->get_result()->fetch_assoc();

if (!$servicio) {
    echo json_encode([
        "ok" => false,
        "error" => "servicio no existe",
        "horarios" => []
    ]);
    exit;
}

$duracion = (int)$servicio['duracion'];
if ($duracion <= 0) $duracion = 30;

/* 🔥 MAPA DE DÍAS (TU BD USA TEXTO) */
$dias = [
    1 => "Lunes",
    2 => "Martes",
    3 => "Miércoles",
    4 => "Jueves",
    5 => "Viernes",
    6 => "Sábado",
    7 => "Domingo"
];

$dia = $dias[(int)date('N', strtotime($fecha))];

/* 🔥 HORARIOS REALES */
$stmt = $conn->prepare("
SELECT hora_inicio, hora_fin
FROM horarios
WHERE barbero_id = ?
AND barberia_id = ?
AND dia_semana = ?
");

$stmt->bind_param("iis", $barbero_id, $barberia_id, $dia);
$stmt->execute();

$res = $stmt->get_result();

$slots = [];

while ($row = $res->fetch_assoc()) {

    $inicio = strtotime($row['hora_inicio']);
    $fin    = strtotime($row['hora_fin']);

    for ($t = $inicio; $t < $fin; $t += ($duracion * 60)) {
        $slots[] = date("H:i", $t);
    }
}

/* 🔥 SI NO HAY HORARIOS */
if (empty($slots)) {
    echo json_encode([
        "ok" => true,
        "horarios" => []
    ]);
    exit;
}

/* 🔥 TURNOS OCUPADOS */
$stmt = $conn->prepare("
SELECT hora, duracion
FROM turnos
WHERE barbero_id=?
AND barberia_id=?
AND fecha=?
AND estado!='cancelado'
");

$stmt->bind_param("iis", $barbero_id, $barberia_id, $fecha);
$stmt->execute();

$res = $stmt->get_result();

$ocupados = [];

while ($r = $res->fetch_assoc()) {

    $ini = strtotime($r['hora']);
    $finT = $ini + ((int)$r['duracion'] * 60);

    foreach ($slots as $s) {
        $st = strtotime($s);

        if ($st >= $ini && $st < $finT) {
            $ocupados[$s] = true;
        }
    }
}

/* 🔥 FILTRAR DISPONIBLES */
$disponibles = [];

foreach ($slots as $s) {
    if (!isset($ocupados[$s])) {
        $disponibles[] = $s;
    }
}

echo json_encode([
    "ok" => true,
    "horarios" => array_values($disponibles)
]);