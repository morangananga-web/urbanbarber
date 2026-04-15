<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

requireRole('barbero');

$id = $_POST['id'] ?? null;
$nombre = trim($_POST['nombre']);
$precio = (float) $_POST['precio'];
$duracion = (int) $_POST['duracion'];
$barberia_id = (int) $_POST['barberia_id'] ?? 0;

// 🔹 Validar datos mínimos
if(!$nombre || !$precio || !$duracion || !$barberia_id){
    die("Faltan datos obligatorios");
}

// 🔹 Evitar duplicados por barbería
$stmtCheck = $conn->prepare("SELECT id FROM servicios WHERE nombre=? AND barberia_id=? ".($id ? "AND id<>?" : ""));
if($id){
    $stmtCheck->bind_param("sii", $nombre, $barberia_id, $id);
}else{
    $stmtCheck->bind_param("si", $nombre, $barberia_id);
}
$stmtCheck->execute();
$resCheck = $stmtCheck->get_result();
if($resCheck->num_rows > 0){
    die("Ya existe un servicio con ese nombre en tu barbería");
}

if($id){
    // 🔹 UPDATE
    $stmt = $conn->prepare("
        UPDATE servicios 
        SET nombre=?, precio=?, duracion=? 
        WHERE id=? AND barberia_id=?
    ");
    $stmt->bind_param("sdiii", $nombre, $precio, $duracion, $id, $barberia_id);
}else{
    // 🔹 INSERT
    $stmt = $conn->prepare("
        INSERT INTO servicios (nombre, precio, duracion, barberia_id) 
        VALUES (?, ?, ?, ?)
    ");
    $stmt->bind_param("sdii", $nombre, $precio, $duracion, $barberia_id);
}

$stmt->execute();

// Redirigir a servicios
header("Location: servicios.php");
exit;
?>