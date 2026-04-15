<?php
require_once(__DIR__ . '/../../../includes/conexion.php');
require_once(__DIR__ . '/../../../includes/auth_saas.php');

header('Content-Type: application/json');

$id_usuario = $_SESSION['usuario_id'] ?? null;

$lat = $_POST['lat'] ?? null;
$lng = $_POST['lng'] ?? null;

if(!$id_usuario || !$lat || !$lng){
    echo json_encode(["success"=>false]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE barberos 
    SET latitud=?, longitud=? 
    WHERE usuario_id=?
");

$stmt->bind_param("ddi", $lat, $lng, $id_usuario);

echo json_encode([
    "success" => $stmt->execute()
]);