<?php

require_once("../includes/conexion.php");
require_once("../app/models/Usuario.php");

class AuthController{

public static function login($email,$password){

global $conn;

$user = Usuario::login($conn,$email);

if($user){

if(password_verify($password,$user["password"])){

session_start();

$_SESSION["usuario_id"]=$user["id"];
$_SESSION["rol"]=$user["rol"];

return $user["rol"];

}

}

return false;

}

}