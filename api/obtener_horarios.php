<?php
define('BASE_PATH', realpath(__DIR__ . '/..'));

require_once BASE_PATH . '/includes/conexion.php';
require_once BASE_PATH . '/includes/auth.php';

header('Content-Type: application/json');

$barbero_id  = (int)($_GET['barbero_id'] ?? 0);
$barberia_id = (int)($_GET['barberia_id'] ?? 0);
$fecha       = $_GET['fecha'] ?? '';

if(!$barbero_id || !$barberia_id || !$fecha){
    echo json_encode([]);
    exit;
}

/* 📅 DIA DE LA SEMANA */
$dias = [
    'Sunday'    => 'Domingo',
    'Monday'    => 'Lunes',
    'Tuesday'   => 'Martes',
    'Wednesday' => 'Miércoles',
    'Thursday'  => 'Jueves',
    'Friday'    => 'Viernes',
    'Saturday'  => 'Sábado'
];

$dia_semana = $dias[date('l', strtotime($fecha))] ?? '';

/* 🕒 HORARIOS CONFIGURADOS */
$stmt = $conn->prepare("
    SELECT hora_inicio, hora_fin 
    FROM horarios 
    WHERE barbero_id=? AND barberia_id=? AND dia_semana=?
");
$stmt->bind_param("iis", $barbero_id, $barberia_id, $dia_semana);
$stmt->execute();
$res = $stmt->get_result();

$horarios = [];

while($r = $res->fetch_assoc()){

    $inicio = strtotime($r['hora_inicio']);
    $fin    = strtotime($r['hora_fin']);

    for($h = $inicio; $h < $fin; $h += 1800){ // cada 30 min
        $horarios[] = date('H:i', $h);
    }
}

/* 🔥 ELIMINAR HORARIOS OCUPADOS */
$stmt = $conn->prepare("
    SELECT hora 
    FROM turnos 
    WHERE barbero_id=? 
    AND barberia_id=? 
    AND fecha=? 
    AND estado IN ('pendiente','confirmado')
");

$stmt->bind_param("iis", $barbero_id, $barberia_id, $fecha);
$stmt->execute();
$res = $stmt->get_result();

$ocupados = [];

while($r = $res->fetch_assoc()){
    $ocupados[] = $r['hora'];
}

/* 🧹 FILTRAR DISPONIBLES */
$disponibles = array_values(array_diff($horarios, $ocupados));

echo json_encode($disponibles);