<?php
require_once('../../includes/conexion.php');

header('Content-Type: application/json');

$barberia_id = (int)($_GET['barberia_id'] ?? 0);
$barbero_id = (int)($_GET['barbero_id'] ?? 0);

$res = [];

if($barberia_id){

$stmt = $conn->prepare("
SELECT AVG(rating_barberia) as avg_rating
FROM reviews
WHERE barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();

$res['barberia'] = $stmt->get_result()->fetch_assoc()['avg_rating'];
}

if($barbero_id){

$stmt = $conn->prepare("
SELECT AVG(rating_barbero) as avg_rating
FROM reviews
WHERE barbero_id=?
");
$stmt->bind_param("i",$barbero_id);
$stmt->execute();

$res['barbero'] = $stmt->get_result()->fetch_assoc()['avg_rating'];
}

echo json_encode($res);