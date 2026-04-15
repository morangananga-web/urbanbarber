<?php
session_start();

//  limpiar variables de sesión
session_unset();

//  destruir sesión completamente
session_destroy();

//  redirigir
header("Location: /urbanbarber/login.php");
exit;