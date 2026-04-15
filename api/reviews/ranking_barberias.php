<?php
require_once('../../includes/conexion.php');

header('Content-Type: application/json');

$result = $conn->query("
SELECT 
    b.id,
    b.nombre,
    COUNT(r.id) as total_reviews,
    AVG(r.rating) as promedio
FROM barberias b
LEFT JOIN reviews r ON r.barberia_id = b.id
GROUP BY b.id
ORDER BY promedio DESC, total_reviews DESC
LIMIT 10
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);