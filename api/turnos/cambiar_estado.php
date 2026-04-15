<?php
require_once('../../includes/conexion.php');
require_once('../../includes/auth_saas.php');

requireStaff();

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$id = (int)($data['id'] ?? 0);
$estado = $data['estado'] ?? 'pendiente';

$permitidos = ['pendiente','confirmado','completado','cancelado'];

if(!in_array($estado, $permitidos)){
    echo json_encode(["ok"=>false,"error"=>"Estado inválido"]);
    exit;
}

/* 🔥 seguridad multi-barbería */
$stmt = $conn->prepare("
    UPDATE turnos t
    JOIN barberos b ON b.id = t.barbero_id
    SET t.estado = ?
    WHERE t.id = ? AND b.usuario_id = ?
");

$user_id = $_SESSION['usuario_id'];

$stmt->bind_param("sii", $estado, $id, $user_id);

$stmt->execute();

echo json_encode([
    "ok" => true,
    "estado" => $estado
]);