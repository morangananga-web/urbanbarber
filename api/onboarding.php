<?php
session_start();
require_once("../includes/conexion.php");

$user = $_SESSION["usuario_id"];
$data = json_decode(file_get_contents("php://input"), true);

$paso = $data["paso"];

$stmt = $conn->prepare("UPDATE usuarios SET onboarding_step=? WHERE id=?");
$stmt->bind_param("ii", $paso, $user);
$stmt->execute();

echo json_encode(["ok"=>true]);