<?php
require_once(__DIR__ . '/../../../includes/conexion.php');
require_once(__DIR__ . '/../../../includes/auth.php');

// 🔒 SOLO DUEÑO
requireRole('admin');

$id = $_GET['id'] ?? null;
$barberia_id = $_SESSION['barberia_id'] ?? null;

if(!$id || !$barberia_id){
    die("Datos inválidos");
}

// 🔍 VERIFICAR QUE EL BARBERO PERTENECE A SU BARBERÍA
$stmt = $conn->prepare("
    SELECT usuario_id 
    FROM barberos 
    WHERE id = ? AND barberia_id = ?
");
$stmt->bind_param("ii", $id, $barberia_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("No autorizado");
}

$barbero = $result->fetch_assoc();
$usuario_id = $barbero['usuario_id'];

// 🔥 TRANSACCIÓN (IMPORTANTE)
$conn->begin_transaction();

try {

    // 1️⃣ Eliminar barbero
    $delBarbero = $conn->prepare("DELETE FROM barberos WHERE id = ?");
    $delBarbero->bind_param("i", $id);
    $delBarbero->execute();

    // 2️⃣ Eliminar usuario (por FK ON DELETE CASCADE puede ser opcional,
    // pero lo hacemos explícito por seguridad)
    $delUsuario = $conn->prepare("DELETE FROM usuarios WHERE id = ?");
    $delUsuario->bind_param("i", $usuario_id);
    $delUsuario->execute();

    // ✅ confirmar
    $conn->commit();

    header("Location: barberos.php");
    exit;

} catch (Exception $e) {

    // ❌ revertir si algo falla
    $conn->rollback();
    echo "Error al eliminar: " . $e->getMessage();
}