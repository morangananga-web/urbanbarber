<?php

class Barberia{

public static function obtenerTodas($conn){

$sql="SELECT * FROM barberias";

$result=$conn->query($sql);

$barberias=[];

while($row=$result->fetch_assoc()){
$barberias[]=$row;
}

return $barberias;

}

}