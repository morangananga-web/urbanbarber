<?php
require_once('../../includes/conexion.php');
require_once('../../includes/auth.php');

requireRole('cliente');

$cliente_id = $_SESSION['usuario_id'];
$barberia_id = $_POST['barberia_id'];
$puntuacion = $_POST['puntuacion'];
$comentario = $_POST['comentario'];

// guardar review
$stmt = $conn->prepare("
INSERT INTO reviews (cliente_id, barberia_id, puntuacion, comentario)
VALUES (?, ?, ?, ?)
");
$stmt->bind_param("iiis", $cliente_id, $barberia_id, $puntuacion, $comentario);
$stmt->execute();

// recalcular rating
$conn->query("
UPDATE barberias b
SET 
rating = (SELECT AVG(puntuacion) FROM reviews WHERE barberia_id = b.id),
total_reviews = (SELECT COUNT(*) FROM reviews WHERE barberia_id = b.id)
WHERE b.id = $barberia_id
");

echo "ok";

if($puntuacion < 1 || $puntuacion > 5){
    die("Puntuación inválida");
}

$check = $conn->prepare("
SELECT id FROM reviews 
WHERE cliente_id=? AND barberia_id=?
");
$check->bind_param("ii",$cliente_id,$barberia_id);
$check->execute();

if($check->get_result()->num_rows > 0){
    die("Ya dejaste una review");
}