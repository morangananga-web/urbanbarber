<?php
require_once('../../includes/conexion.php');

date_default_timezone_set('America/Argentina/Buenos_Aires');

header('Content-Type: application/json');

$ahora = date('Y-m-d H:i:s');

/* 🔥 actualizar turnos vencidos */
$sql = "
UPDATE turnos
SET estado = 'completado'
WHERE estado IN ('pendiente','confirmado')
AND CONCAT(fecha,' ',hora) < '$ahora'
";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode([
        "ok" => false,
        "error" => $conn->error
    ]);
    exit;
}

/* 🔥 cantidad afectada */
echo json_encode([
    "ok" => true,
    "mensaje" => "Turnos actualizados correctamente",
    "afectados" => $conn->affected_rows,
    "fecha" => $ahora
]);