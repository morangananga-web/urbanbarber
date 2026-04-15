<?php
require_once('../../includes/conexion.php');
require_once('../../includes/auth.php');

header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

$cliente_id  = $_SESSION['usuario_id'] ?? 0;
$turno_id    = (int)($data['turno_id'] ?? 0);
$barberia_id = (int)($data['barberia_id'] ?? 0);
$rating      = (int)($data['rating'] ?? 0);
$comentario  = trim($data['comentario'] ?? '');

if(!$cliente_id || !$turno_id || !$barberia_id || !$rating){
    echo json_encode(["ok"=>false,"error"=>"Datos incompletos"]);
    exit;
}

/* 🔒 VALIDAR TURNO REAL */
$stmt = $conn->prepare("
SELECT * FROM turnos 
WHERE id=? AND cliente_id=? AND estado='completado'
");
$stmt->bind_param("ii",$turno_id,$cliente_id);
$stmt->execute();
$turno = $stmt->get_result()->fetch_assoc();

if(!$turno){
    echo json_encode(["ok"=>false,"error"=>"Turno inválido"]);
    exit;
}

/* ⛔ ANTIFRAUDE TIEMPO */
$fecha_turno = strtotime($turno['fecha'].' '.$turno['hora']);
if(time() < $fecha_turno){
    echo json_encode(["ok"=>false,"error"=>"Aún no podés calificar"]);
    exit;
}

/* ⛔ DUPLICADO */
$check = $conn->prepare("
SELECT id FROM reviews WHERE turno_id=? AND cliente_id=?
");
$check->bind_param("ii",$turno_id,$cliente_id);
$check->execute();

if($check->get_result()->num_rows > 0){
    echo json_encode(["ok"=>false,"error"=>"Ya calificaste"]);
    exit;
}

/* 💾 INSERT */
$stmt = $conn->prepare("
INSERT INTO reviews 
(cliente_id, barberia_id, turno_id, rating, comentario, fecha)
VALUES (?,?,?,?,?,NOW())
");

$stmt->bind_param("iiiis",
    $cliente_id,
    $barberia_id,
    $turno_id,
    $rating,
    $comentario
);

$stmt->execute();

/* 📊 ACTUALIZAR RATING */
$conn->query("
UPDATE barberias b
SET 
rating = (
    SELECT AVG(rating) FROM reviews WHERE barberia_id = b.id
),
total_reviews = (
    SELECT COUNT(*) FROM reviews WHERE barberia_id = b.id
)
WHERE b.id = $barberia_id
");

echo json_encode(["ok"=>true]);