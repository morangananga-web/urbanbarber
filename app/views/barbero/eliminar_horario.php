<?php
require_once('../../../includes/conexion.php');

$id = $_POST['id'];

$stmt = $conn->prepare("DELETE FROM horarios WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();