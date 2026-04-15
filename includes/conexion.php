<?php
// 🚀 SOLO configurar si la sesión NO está iniciada
if (session_status() === PHP_SESSION_NONE) {

    // 🔥 CONFIGURACIÓN DE SESIÓN (ANTES de iniciar)
    ini_set('session.gc_maxlifetime', 604800); // 7 días
    session_set_cookie_params(604800);

    session_start();
}

// 🔄 RECONSTRUIR SESIÓN DESDE COOKIE
if (!isset($_SESSION['usuario_id']) && isset($_COOKIE['usuario_id'])) {
    $_SESSION['usuario_id'] = $_COOKIE['usuario_id'];
}

// 🔌 CONEXIÓN DB
$host = "localhost";
$user = "root";
$pass = "";
$db   = "urbanbarber";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error conexión " . $conn->connect_error);
}

$conn->set_charset("utf8");

// 🌐 URL BASE DEL PROYECTO (🔥 ESTO TE ARREGLA TODO)
if (!defined('BASE_URL')) {
    define('BASE_URL', 'http://localhost/urbanbarber/app');
}
?>