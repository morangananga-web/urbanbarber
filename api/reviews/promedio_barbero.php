<?php
require_once('../../includes/conexion.php');
header('Content-Type: application/json');

$barbero_id = (int)($_GET['barbero_id'] ?? 0);

$stmt = $conn->prepare("
SELECT 
    COUNT(*) as total,
    IFNULL(AVG(rating),0) as promedio
FROM reviews
WHERE barbero_id=?
");

$stmt->bind_param("i",$barbero_id);
$stmt->execute();

echo json_encode($stmt->get_result()->fetch_assoc());