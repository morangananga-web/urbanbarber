<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

$cliente_id = $_SESSION['usuario_id'] ?? 0;
$cliente_nombre = $_SESSION['nombre'] ?? 'Cliente';

$barbero_id = (int) ($_POST['barbero_id'] ?? 0);
$barberia_id = (int) ($_POST['barberia_id'] ?? 0);
$servicio_id = (int) ($_POST['servicio_id'] ?? 0);
$fecha = $_POST['fecha'] ?? '';
$hora = $_POST['hora'] ?? '';

if(!$barbero_id || !$barberia_id || !$servicio_id || !$fecha || !$hora){
    echo json_encode(['success'=>false,'error'=>'Faltan datos']);
    exit;
}

// Verificar si ya está ocupado
$check = $conn->query("
    SELECT id 
    FROM turnos 
    WHERE barbero_id=$barbero_id 
    AND fecha='$fecha' 
    AND hora='$hora'
");

if($check->num_rows > 0){
    echo json_encode(['success'=>false,'error'=>'Horario ocupado']);
    exit;
}

// Insertar turno
$stmt = $conn->prepare("
    INSERT INTO turnos 
    (cliente_id, cliente_nombre, barbero_id, barberia_id, servicio_id, fecha, hora) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("isiiiss", $cliente_id, $cliente_nombre, $barbero_id, $barberia_id, $servicio_id, $fecha, $hora);

if($stmt->execute()){
    echo json_encode(['success'=>true]);
}else{
    echo json_encode(['success'=>false,'error'=>'Error al guardar']);
}