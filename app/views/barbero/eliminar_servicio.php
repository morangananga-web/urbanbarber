<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

requireRole('barbero');

// 🔹 Obtener barbería del barbero logueado
$id_barbero = $_SESSION['usuario_id'];
$stmt = $conn->prepare("SELECT id FROM barberias WHERE barbero_id=? LIMIT 1");
$stmt->bind_param("i", $id_barbero);
$stmt->execute();
$barberia = $stmt->get_result()->fetch_assoc();
$barberia_id = $barberia['id'] ?? 0;

if(!$barberia_id){
    die("No se encontró la barbería asociada");
}

// 🔹 Obtener ID del servicio a eliminar
$id = (int)($_GET['id'] ?? 0);
if(!$id){
    die("ID de servicio inválido");
}

// 🔹 Eliminar servicio de la barbería
$stmtDel = $conn->prepare("DELETE FROM servicios WHERE id=? AND barberia_id=?");
$stmtDel->bind_param("ii", $id, $barberia_id);
$stmtDel->execute();

// 🔹 Redirigir a servicios
header("Location: servicios.php");
exit;
?>