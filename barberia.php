<?php

require_once("includes/conexion.php");

$slug = $_GET["slug"] ?? '';

$sql = "SELECT * FROM barberias WHERE slug='$slug'";

$result = $conn->query($sql);

$barberia = $result->fetch_assoc();

if(!$barberia){
echo "Barbería no encontrada";
exit;
}

?>

<h1><?php echo $barberia["nombre"]; ?></h1>

<p><?php echo $barberia["direccion"]; ?></p>

<a href="login.php">Reservar turno</a>