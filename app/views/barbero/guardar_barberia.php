<?php
session_start();
require_once(__DIR__ . "/../../../includes/conexion.php");

$id = $_SESSION['usuario_id'];

// obtener barberia
$stmt = $conn->prepare("SELECT barberia_id FROM barberos WHERE usuario_id=?");
$stmt->bind_param("i",$id);
$stmt->execute();
$barberia_id = $stmt->get_result()->fetch_assoc()['barberia_id'];

// uploads
$logo = null;
$banner = null;

if(!empty($_FILES['logo']['name'])){
    $logo = time()."_".$_FILES['logo']['name'];
    move_uploaded_file($_FILES['logo']['tmp_name'], "../../../uploads/".$logo);
}

if(!empty($_FILES['banner']['name'])){
    $banner = time()."_".$_FILES['banner']['name'];
    move_uploaded_file($_FILES['banner']['tmp_name'], "../../../uploads/".$banner);
}

// update dinámico
$query = "UPDATE barberias SET nombre=?,direccion=?,telefono=?,slug=?";
$params = [$_POST['nombre'],$_POST['direccion'],$_POST['telefono'],$_POST['slug']];
$types = "ssss";

if($logo){
    $query .= ", logo=?";
    $params[] = $logo;
    $types .= "s";
}

if($banner){
    $query .= ", banner=?";
    $params[] = $banner;
    $types .= "s";
}

$query .= " WHERE id=?";
$params[] = $barberia_id;
$types .= "i";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();

header("Location: mi_barberia.php");