<?php

class Usuario{

public static function crear($conn,$nombre,$email,$password,$tipo){

$password = password_hash($password,PASSWORD_DEFAULT);

$sql="INSERT INTO usuarios(nombre,email,password,tipo)
VALUES('$nombre','$email','$password','$tipo')";

return $conn->query($sql);

}

public static function login($conn,$email){

$sql="SELECT * FROM usuarios WHERE email='$email'";

$result=$conn->query($sql);

return $result->fetch_assoc();

}

}