<?php
require_once('../includes/conexion.php');
require_once('../includes/auth.php');

header('Content-Type: application/json');

$id_cliente = $_SESSION['usuario_id'] ?? null;

if(!$id_cliente){
    echo json_encode(["ok"=>false,"error"=>"No autorizado"]);
    exit;
}

$id = (int)($_GET['id'] ?? 0);

if(!$id){
    echo json_encode(["ok"=>false,"error"=>"ID inválido"]);
    exit;
}

/* 🔥 TRAER TURNO */
$stmt = $conn->prepare("
SELECT id, cliente_id, barbero_id, fecha, hora, estado
FROM turnos
WHERE id=? AND cliente_id=?
");
$stmt->bind_param("ii",$id,$id_cliente);
$stmt->execute();

$turno = $stmt->get_result()->fetch_assoc();

if(!$turno){
    echo json_encode(["ok"=>false,"error"=>"Turno no encontrado"]);
    exit;
}

if($turno['estado'] === 'cancelado'){
    echo json_encode(["ok"=>false,"error"=>"Ya está cancelado"]);
    exit;
}

/* 🔥 VALIDAR TIEMPO (2 horas) */
date_default_timezone_set('America/Argentina/Buenos_Aires');

$fecha_turno = strtotime($turno['fecha'].' '.$turno['hora']);
$ahora = time();

if($fecha_turno <= $ahora){
    echo json_encode(["ok"=>false,"error"=>"El turno ya pasó"]);
    exit;
}

if((($fecha_turno - $ahora) / 3600) < 2){
    echo json_encode(["ok"=>false,"error"=>"No podés cancelar con menos de 2 horas"]);
    exit;
}

/* 🔥 CANCELAR */
$stmt = $conn->prepare("
UPDATE turnos 
SET estado='cancelado'
WHERE id=? AND cliente_id=?
");

$stmt->bind_param("ii",$id,$id_cliente);

if(!$stmt->execute()){
    echo json_encode(["ok"=>false,"error"=>"Error al cancelar"]);
    exit;
}

/* 🔔 NOTIFICACIÓN */
$mensaje = "❌ Cancelación de turno {$turno['fecha']} {$turno['hora']}";

$stmt = $conn->prepare("
INSERT INTO notificaciones (usuario_id, mensaje)
VALUES (?,?)
");
$stmt->bind_param("is",$turno['barbero_id'],$mensaje);
$stmt->execute();

echo json_encode(["ok"=>true]);