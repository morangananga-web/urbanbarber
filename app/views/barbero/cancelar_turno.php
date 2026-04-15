<?php
require_once('../../../includes/conexion.php');

$id = $_GET['id'];

$conn->query("DELETE FROM turnos WHERE id = $id");

header("Location: calendario.php");