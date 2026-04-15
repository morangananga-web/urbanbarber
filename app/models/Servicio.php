<?php

class Servicio{

public static function obtenerPorBarberia($conn,$barberia_id){

$sql="SELECT * FROM servicios WHERE barberia_id='$barberia_id'";

$result=$conn->query($sql);

$servicios=[];

while($row=$result->fetch_assoc()){
$servicios[]=$row;
}

return $servicios;

}

}