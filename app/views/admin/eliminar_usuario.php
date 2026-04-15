<?php
require_once(__DIR__.'/../../../includes/conexion.php');
$conn->query("DELETE FROM usuarios WHERE id=".$_GET['id']);
header("Location: usuarios.php");