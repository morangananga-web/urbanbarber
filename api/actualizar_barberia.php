<?php
require_once('../../includes/conexion.php');

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$direccion = $_POST['direccion'];
$tipo = $_POST['tipo'];

$conn->query("
UPDATE barberias 
SET nombre='$nombre', direccion='$direccion', tipo='$tipo'
WHERE id=$id
");

header("Location: ../app/views/admin/barberias.php");
exit;