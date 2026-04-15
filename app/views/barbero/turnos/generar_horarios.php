<?php
require_once(__DIR__ . '/../../../../includes/conexion.php');
require_once(__DIR__ . '/../../../../includes/auth.php');

/**
 * 🔧 GUARDAR HORARIOS DEL BARBERO
 */
function guardarHorarios($barbero_id, $dias) {
    global $conn;

    if(!$barbero_id) return;

    foreach ($dias as $dia => $horas) {

        $inicio = $horas[0] ?? null;
        $fin    = $horas[1] ?? null;

        if(!$inicio || !$fin) continue;

        if (!preg_match('/^\d{2}:\d{2}$/', $inicio) || !preg_match('/^\d{2}:\d{2}$/', $fin)) {
            continue;
        }

        if (strtotime($inicio) >= strtotime($fin)) {
            continue;
        }

        $stmt = $conn->prepare("
            INSERT INTO horarios (barbero_id, dia_semana, hora_inicio, hora_fin)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
                hora_inicio = VALUES(hora_inicio), 
                hora_fin = VALUES(hora_fin)
        ");
        $stmt->bind_param("isss", $barbero_id, $dia, $inicio, $fin);
        $stmt->execute();
    }
}

/**
 * 🔥 GENERAR HORARIOS DISPONIBLES (PRO)
 */
function generarHorarios($barbero_id, $fecha, $servicio_id = null){
    global $conn;

    if(!$barbero_id || !$fecha) return [];

    // 🚫 BLOQUEOS (VACACIONES) 🔥🔥🔥
    $stmt = $conn->prepare("
        SELECT 1 FROM bloqueos 
        WHERE barbero_id=? 
        AND ? BETWEEN fecha_inicio AND fecha_fin
        LIMIT 1
    ");
    $stmt->bind_param("is", $barbero_id, $fecha);
    $stmt->execute();

    if($stmt->get_result()->num_rows > 0){
        return []; // ⛔ BLOQUEADO
    }

    // 🔍 Validar barbero
    $check = $conn->prepare("SELECT id FROM barberos WHERE id=? LIMIT 1");
    $check->bind_param("i",$barbero_id);
    $check->execute();
    if($check->get_result()->num_rows === 0) return [];

    // 📅 Día en español
    $dias = [
        'Monday'=>'Lunes','Tuesday'=>'Martes','Wednesday'=>'Miércoles',
        'Thursday'=>'Jueves','Friday'=>'Viernes','Saturday'=>'Sábado','Sunday'=>'Domingo'
    ];
    $dia = $dias[date('l', strtotime($fecha))] ?? null;
    if(!$dia) return [];

    // ⏰ Obtener horario
    $stmt = $conn->prepare("
        SELECT hora_inicio, hora_fin 
        FROM horarios 
        WHERE barbero_id=? AND dia_semana=? LIMIT 1
    ");
    $stmt->bind_param("is",$barbero_id,$dia);
    $stmt->execute();
    $horario = $stmt->get_result()->fetch_assoc();

    if(!$horario || !$horario['hora_inicio'] || !$horario['hora_fin']) return [];

    $inicio = strtotime($horario['hora_inicio']);
    $fin    = strtotime($horario['hora_fin']);

    if($inicio >= $fin) return [];

    // 🔥 Duración servicio
    $duracion = 30;
    if($servicio_id){
        $stmt = $conn->prepare("SELECT duracion FROM servicios WHERE id=?");
        $stmt->bind_param("i",$servicio_id);
        $stmt->execute();
        $s = $stmt->get_result()->fetch_assoc();
        if($s && $s['duracion']){
            $duracion = intval($s['duracion']);
        }
    }

    $buffer = 0;

    $intervalo = 30 * 60;
    $duracion_seg = $duracion * 60;
    $buffer_seg = $buffer * 60;

    $slots = [];

    // ✅ GENERAR slots correctos
    for($h = $inicio; $h <= ($fin - $duracion_seg); $h += $intervalo){
        $slots[] = date("H:i", $h);
    }

    // 🔥 TURNOS OCUPADOS
    $stmt2 = $conn->prepare("
        SELECT hora, duracion 
        FROM turnos 
        WHERE barbero_id=? AND fecha=? 
        AND estado != 'cancelado'
    ");
    $stmt2->bind_param("is",$barbero_id,$fecha);
    $stmt2->execute();
    $res2 = $stmt2->get_result();

    $turnos = [];
    while($t = $res2->fetch_assoc()){
        if(!$t['hora']) continue;

        $inicio_turno = strtotime($t['hora']);
        $dur = intval($t['duracion'] ?? 30);
        $fin_turno = $inicio_turno + ($dur * 60) + $buffer_seg;

        $turnos[] = [
            'inicio' => $inicio_turno,
            'fin' => $fin_turno
        ];
    }

    // 🔥 FILTRO PRO
    $disponibles = [];

    foreach($slots as $slot){

        $inicio_slot = strtotime($slot);
        $fin_slot = $inicio_slot + $duracion_seg;

        $ocupado = false;

        foreach($turnos as $t){
            if(
                ($inicio_slot < $t['fin']) &&
                ($fin_slot > $t['inicio'])
            ){
                $ocupado = true;
                break;
            }
        }

        if(!$ocupado){
            $disponibles[] = $slot;
        }
    }

    sort($disponibles);

    return $disponibles;
}

/**
 * 🔥 HORARIOS INICIALES
 */
function generar_horarios_iniciales($barbero_id) {

    if(!$barbero_id) return;

    $dias = [
        'Lunes'=>['09:00','20:00'],
        'Martes'=>['09:00','20:00'],
        'Miércoles'=>['09:00','20:00'],
        'Jueves'=>['09:00','20:00'],
        'Viernes'=>['09:00','20:00'],
        'Sábado'=>['09:00','20:00'],
        'Domingo'=>['10:00','18:00']
    ];

    guardarHorarios($barbero_id, $dias);
}