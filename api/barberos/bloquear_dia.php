<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth.php';

requireRole('barbero');

$data = json_decode(file_get_contents("php://input"), true);

$fecha = $data['fecha'] ?? '';
$barberia_id = (int)($data['barberia_id'] ?? 0);
$id_barbero = (int)$_SESSION['usuario_id'];

// 🔒 VALIDACIONES
if(!$fecha || !$barberia_id){
    echo json_encode(["success"=>false,"error"=>"Datos incompletos"]);
    exit;
}

if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$fecha)){
    echo json_encode(["success"=>false,"error"=>"Formato de fecha inválido"]);
    exit;
}

// 🔥 EVITAR DUPLICADOS
$stmtCheck = $conn->prepare("
    SELECT id 
    FROM bloqueos 
    WHERE barbero_id=? 
    AND barberia_id=? 
    AND fecha_inicio=? 
    AND fecha_fin=?
");
$stmtCheck->bind_param("iiss", $id_barbero, $barberia_id, $fecha, $fecha);
$stmtCheck->execute();

if($stmtCheck->get_result()->num_rows > 0){
    echo json_encode([
        "success"=>false,
        "error"=>"Este día ya está bloqueado"
    ]);
    exit;
}

// 🔥 INSERT
$stmtInsert = $conn->prepare("
    INSERT INTO bloqueos (barbero_id, barberia_id, fecha_inicio, fecha_fin)
    VALUES (?,?,?,?)
");
$stmtInsert->bind_param("iiss", $id_barbero, $barberia_id, $fecha, $fecha);

if($stmtInsert->execute()){
    echo json_encode([
        "success"=>true,
        "message"=>"Día bloqueado correctamente"
    ]);
}else{
    echo json_encode([
        "success"=>false,
        "error"=>"No se pudo bloquear el día"
    ]);
}