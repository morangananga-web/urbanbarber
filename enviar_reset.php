<?php
require_once(__DIR__ . "/includes/conexion.php");
require_once(__DIR__ . "/includes/mailer.php");

$email = $_POST["email"] ?? "";

// Respuesta SIEMPRE igual (seguridad SaaS)
$respuesta = "Si el email existe, revisá tu bandeja 📩";

// Validar email básico
if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo $respuesta;
    exit;
}

// Verificar si existe usuario
$stmt = $conn->prepare("SELECT id FROM usuarios WHERE email=? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows > 0){

    // 🔐 Generar token real
    $token = bin2hex(random_bytes(32));

    // 🔐 Hashear token (NO guardar el real)
    $token_hash = password_hash($token, PASSWORD_DEFAULT);

    $expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

    // 🧹 Borrar tokens anteriores (evita spam / duplicados)
    $stmt = $conn->prepare("DELETE FROM password_resets WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    // 💾 Guardar nuevo token
    $stmt = $conn->prepare("
        INSERT INTO password_resets (email, token_hash, expiracion)
        VALUES (?,?,?)
    ");
    $stmt->bind_param("sss", $email, $token_hash, $expira);
    $stmt->execute();

    // 🔗 Link recuperación
    $link = "http://localhost/urbanbarber/reset_password.php?token=$token&email=$email";

    // 📧 EMAIL PRO (listo para Brevo o SMTP)
    $html = "
    <div style='font-family:sans-serif'>
        <h2>🔐 Recuperar contraseña</h2>
        <p>Hacé click en el botón para crear una nueva contraseña:</p>

        <a href='$link' 
           style='display:inline-block;padding:12px 20px;
                  background:#22c55e;color:white;
                  text-decoration:none;border-radius:8px;font-weight:bold;'>
           Resetear contraseña
        </a>

        <p style='margin-top:15px;font-size:13px;color:#555;'>
            Este link expira en 1 hora.
        </p>
    </div>
    ";

    // 🚀 Enviar mail
    enviarMail($email, "Recuperar contraseña - UrbanBarber", $html);
}

// 🔒 Nunca revelar info
echo $respuesta;