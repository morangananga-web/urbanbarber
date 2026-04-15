<?php
header('Content-Type: application/json');

// 🔌 Conexión
require_once __DIR__ . '/../includes/conexion.php';

// 🔹 Modelo Turno
require_once __DIR__ . '/../app/models/Turno.php';

// 🔹 Parámetros seguros
$barberia_id = isset($_GET["barberia_id"]) ? (int) $_GET["barberia_id"] : null;
$fecha = isset($_GET["fecha"]) ? $_GET["fecha"] : null;

if (!$barberia_id || !$fecha) {
    echo json_encode([
        "error" => "Faltan parámetros barberia_id o fecha"
    ]);
    exit();
}

// 🔹 Obtener turnos
try {
    if (!class_exists('Turno')) {
        throw new Exception("Clase Turno no encontrada. Revisa la ruta a Turno.php");
    }

    $turnos = Turno::obtenerPorFecha($conn, $barberia_id, $fecha);

    // Evita keys no numéricas
    if (!is_array($turnos)) $turnos = [];

    echo json_encode(array_values($turnos));

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "error" => "Error al obtener turnos",
        "detalle" => $e->getMessage()
    ]);
}
?>