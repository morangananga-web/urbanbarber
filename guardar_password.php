<?php
require_once(__DIR__ . "/includes/conexion.php");

$email = $_POST["email"] ?? "";
$token = $_POST["token"] ?? "";
$password = $_POST["password"] ?? "";

// Validaciones básicas
if(!$email || !$token || !$password){
    die("Datos inválidos");
}

// 🔐 Hashear nueva contraseña
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Buscar token válido
$stmt = $conn->prepare("
    SELECT * FROM password_resets 
    WHERE email=? AND expiracion > NOW()
    LIMIT 1
");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows == 0){
    die("Token inválido o expirado");
}

$data = $res->fetch_assoc();

// 🔐 Verificar token con hash
if(!password_verify($token, $data["token_hash"])){
    die("Token inválido");
}

// 💾 Actualizar contraseña
$stmt = $conn->prepare("UPDATE usuarios SET password=? WHERE email=?");
$stmt->bind_param("ss", $passwordHash, $email);
$stmt->execute();

// 🧹 Eliminar token (evita reutilización)
$stmt = $conn->prepare("DELETE FROM password_resets WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();

echo "OK";