<?php

require_once("../includes/conexion.php");

$barberia=$_POST["barberia"];
$dia=$_POST["dia"];
$inicio=$_POST["inicio"];
$fin=$_POST["fin"];

$sql="INSERT INTO horarios_barberia(barberia_id,dia_semana,hora_inicio,hora_fin)
VALUES('$barberia','$dia','$inicio','$fin')";

$conn->query($sql);

echo json_encode([
"status"=>"ok"
]);