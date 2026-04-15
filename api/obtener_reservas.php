<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

requireRole('barbero');

$barbero_id = (int)($_GET['barbero_id'] ?? 0);
$barberia_id = (int)($_GET['barberia_id'] ?? 0);
$fecha = $_GET['fecha'] ?? '';

header('Content-Type: application/json');

if(!$barbero_id || !$barberia_id || !$fecha){
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT hora, cliente FROM turnos WHERE barbero_id=? AND barberia_id=? AND fecha=? ORDER BY hora ASC");
$stmt->bind_param("iis",$barbero_id,$barberia_id,$fecha);
$stmt->execute();
$res = $stmt->get_result();

$turnos = [];
while($r=$res->fetch_assoc()){
    $turnos[] = $r;
}

echo json_encode($turnos);
?>