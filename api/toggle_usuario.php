<?php
require_once('../includes/conexion.php');

$id = $_GET['id'];

$conn->query("
UPDATE usuarios 
SET activo = IF(activo=1, 0, 1)
WHERE id=$id
");

header("Location: ../app/views/admin/usuarios.php");
exit;