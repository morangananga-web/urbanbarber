<?php
require_once('../../includes/conexion.php');

$id = $_POST['id'];
$rol = $_POST['rol'];

$conn->query("UPDATE usuarios SET rol='$rol' WHERE id=$id");

header("Location: ../app/views/admin/usuarios.php");
exit;