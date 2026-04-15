<?php

class Turno{

// crear turno con verificacion de horario ocupado
public static function crear($conn,$cliente,$barberia,$servicio,$fecha,$hora){

// verificar si el horario ya está ocupado
$sql="SELECT id FROM turnos
WHERE barberia_id='$barberia'
AND fecha='$fecha'
AND hora='$hora'";

$result=$conn->query($sql);

if($result && $result->num_rows > 0){
return "ocupado";
}

// guardar turno
$sql="INSERT INTO turnos(cliente_id,barberia_id,servicio_id,fecha,hora)
VALUES('$cliente','$barberia','$servicio','$fecha','$hora')";

if($conn->query($sql)){
return "ok";
}else{
return "error";
}

}


// obtener turnos por barberia
public static function obtenerPorBarberia($conn,$barberia_id){

$sql="SELECT turnos.*, usuarios.nombre AS cliente
FROM turnos
JOIN usuarios ON turnos.cliente_id = usuarios.id
WHERE barberia_id='$barberia_id'
ORDER BY fecha,hora";

$result=$conn->query($sql);

$turnos=[];

while($row=$result->fetch_assoc()){
$turnos[]=$row;
}

return $turnos;

}

}