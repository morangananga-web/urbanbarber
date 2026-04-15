<?php
require_once('../../../includes/conexion.php');

$id = $_POST['id'];
$estado = $_POST['estado'];

$conn->query("
UPDATE turnos 
SET estado = '$estado' 
WHERE id = $id
");