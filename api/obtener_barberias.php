<?php

require_once("../includes/conexion.php");
require_once("../app/models/Barberia.php");

$barberias = Barberia::obtenerTodas($conn);

echo json_encode($barberias);

?>