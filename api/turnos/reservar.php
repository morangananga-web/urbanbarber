<?php

error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

require_once(__DIR__ . '/../../includes/conexion.php');
require_once(__DIR__ . '/../../includes/auth_saas.php');

session_start();

/* 🔐 CLIENTE LOGUEADO */
$cliente_id = $_SESSION['usuario_id'] ?? null;

if (!$cliente_id) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "No autorizado"
    ]);
    exit;
}

/* 📦 INPUT */
$barbero_id  = (int)($_POST['barbero_id'] ?? 0);
$barberia_id = (int)($_POST['barberia_id'] ?? 0);
$servicio_id = (int)($_POST['servicio_id'] ?? 0);
$fecha       = trim($_POST['fecha'] ?? '');
$hora        = trim($_POST['hora'] ?? '');

if (!$barbero_id || !$barberia_id || !$servicio_id || !$fecha || !$hora) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Datos incompletos"
    ]);
    exit;
}

/* 🏢 VALIDAR BARBERÍA */
$stmt = $conn->prepare("SELECT id FROM barberias WHERE id=?");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();

if ($stmt->get_result()->num_rows === 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Barbería inválida"
    ]);
    exit;
}

/* 💈 VALIDAR SERVICIO */
$stmt = $conn->prepare("
    SELECT duracion, precio
    FROM servicios
    WHERE id=? AND barberia_id=?
");
$stmt->bind_param("ii", $servicio_id, $barberia_id);
$stmt->execute();

$servicio = $stmt->get_result()->fetch_assoc();

if (!$servicio) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Servicio inválido"
    ]);
    exit;
}

$duracion = (int)$servicio['duracion'];
$precio   = (int)$servicio['precio'];

/* 📱 TELÉFONO CLIENTE */
$stmt = $conn->prepare("
    SELECT telefono
    FROM usuarios
    WHERE id=?
");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

$telefono = $user['telefono'] ?? '000000000';

/* ⏱ FUNCIÓN TIEMPO */
function toMin($t) {
    $p = explode(':', $t);
    return ((int)$p[0] * 60) + (int)$p[1];
}

$inicio = toMin($hora);
$fin    = $inicio + $duracion;

/* 🚫 VALIDAR SOLAPAMIENTO */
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

while ($t = $res->fetch_assoc()) {

    $ti = toMin($t['hora']);
    $tf = $ti + (int)$t['duracion'];

    if ($inicio < $tf && $fin > $ti) {
        echo json_encode([
            "ok" => false,
            "mensaje" => "Horario ocupado"
        ]);
        exit;
    }
}

/* 🧾 INSERT TURNOS */
$stmt = $conn->prepare("
    INSERT INTO turnos
    (cliente_id, barberia_id, servicio_id, fecha, hora, barbero_id, precio, duracion, telefono)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

if (!$stmt) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error interno: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param(
    "iiissiiis",
    $cliente_id,
    $barberia_id,
    $servicio_id,
    $fecha,
    $hora,
    $barbero_id,
    $precio,
    $duracion,
    $telefono
);

/* ✅ RESPUESTA FINAL */
if ($stmt->execute()) {
    echo json_encode([
        "ok" => true,
        "mensaje" => "Turno reservado correctamente"
    ]);
} else {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Error DB: " . $stmt->error
    ]);
}

exit;