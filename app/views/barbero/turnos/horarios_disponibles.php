<?php
require_once(__DIR__ . '/../../../../includes/conexion.php');
require_once(__DIR__ . '/../../../../includes/auth.php');

// 🔥 IMPORTANTE: traer motor PRO
require_once(__DIR__ . '/generar_horarios.php');

header('Content-Type: application/json');

$barbero_id  = $_GET['barbero_id'] ?? null;
$fecha       = $_GET['fecha'] ?? null;
$servicio_id = $_GET['servicio_id'] ?? null;

if (!$barbero_id || !$fecha) {
    echo json_encode([
        'success' => false,
        'horarios' => [],
        'error' => 'Faltan parámetros'
    ]);
    exit;
}

// 🔥 USAR SISTEMA PRO
$horarios = generarHorarios($barbero_id, $fecha, $servicio_id);

// 🚫 Si está bloqueado (vacaciones)
if(empty($horarios)){
    echo json_encode([
        'success' => true,
        'horarios' => [],
        'mensaje' => 'No hay disponibilidad (cerrado o sin horarios)'
    ]);
    exit;
}

// ✅ RESPUESTA FINAL
echo json_encode([
    'success' => true,
    'horarios' => $horarios
]);