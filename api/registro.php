<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
session_regenerate_id(true);

$baseDir = realpath(__DIR__ . '/..');
require_once $baseDir . '/includes/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre   = trim($_POST['nombre'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password_raw = $_POST['password'] ?? '';
    $telefono = trim($_POST['telefono'] ?? '');

    // 🔥 FIX SOLO ROL
    $rol = strtolower(trim($_POST['rol'] ?? ''));

    // compatibilidad con versiones viejas del sistema
    if ($rol === 'barbero') {
        $rol = 'owner';
    }

    $roles_validos = ['cliente', 'owner'];

    if (!$nombre || !$email || !$password_raw || !$telefono || !$rol) {
        die("Faltan datos obligatorios");
    }

    if (!in_array($rol, $roles_validos)) {
        die("Rol inválido: " . $rol);
    }

    $password = password_hash($password_raw, PASSWORD_DEFAULT);

    /* =========================
       CHECK EMAIL
    ========================= */
    $check = $conn->prepare("SELECT id FROM usuarios WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("El email ya está registrado");
    }

    /* =========================
       INSERT USER
    ========================= */
    $stmt = $conn->prepare("
        INSERT INTO usuarios (nombre,email,password,telefono,rol,activo)
        VALUES (?,?,?,?,?,1)
    ");
    $stmt->bind_param("sssss", $nombre, $email, $password, $telefono, $rol);
    $stmt->execute();

    $usuario_id = $stmt->insert_id;

    $_SESSION['usuario_id'] = $usuario_id;
    $_SESSION['rol'] = $rol;
    $_SESSION['nombre'] = $nombre;

    $redirect = "";

    /* =========================
       CLIENTE
    ========================= */
    if ($rol === 'cliente') {

        $stmt2 = $conn->prepare("
            INSERT INTO clientes (id, telefono)
            VALUES (?, ?)
        ");
        $stmt2->bind_param("is", $usuario_id, $telefono);
        $stmt2->execute();

        $redirect = "/urbanbarber/app/views/cliente/dashboard.php";
    }

    /* =========================
       OWNER (CREA BARBERÍA)
    ========================= */
    elseif ($rol === 'owner') {

        $tipo_servicio   = $_POST['tipo_servicio'] ?? 'local';
        $nombre_barberia = trim($_POST['nombre_barberia'] ?? '');
        $direccion       = trim($_POST['direccion'] ?? '');
        $localidad       = trim($_POST['localidad'] ?? '');

        if (!$nombre_barberia) {
            die("El nombre del negocio es obligatorio");
        }

        /* CREAR BARBERÍA */
        $stmt3 = $conn->prepare("
            INSERT INTO barberias (nombre, direccion, localidad, telefono, tipo)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt3->bind_param(
            "sssss",
            $nombre_barberia,
            $direccion,
            $localidad,
            $telefono,
            $tipo_servicio
        );

        $stmt3->execute();

        $barberia_id = $stmt3->insert_id;

        /* CREAR OWNER EN BARBEROS */
        $stmtBarbero = $conn->prepare("
            INSERT INTO barberos (usuario_id, telefono, barberia_id, es_dueno)
            VALUES (?, ?, ?, 1)
        ");
        $stmtBarbero->bind_param("isi", $usuario_id, $telefono, $barberia_id);
        $stmtBarbero->execute();

        /* LINK USUARIO */
        $update = $conn->prepare("
            UPDATE usuarios SET barberia_id=? WHERE id=?
        ");
        $update->bind_param("ii", $barberia_id, $usuario_id);
        $update->execute();

        $redirect = "/urbanbarber/app/views/barbero/dashboard.php";
    }

    /* =========================
       SUCCESS UI
    ========================= */
    echo '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro exitoso</title>
<style>
body{margin:0;font-family:Arial;background:#0f172a;display:flex;align-items:center;justify-content:center;height:100vh;color:white;}
.box{background:#1e293b;padding:40px;border-radius:16px;text-align:center;}
</style>
</head>
<body>
<div class="box">
    <h1>✅ Registro exitoso</h1>
    <p>Bienvenido '.$nombre.'</p>
    <p>Redirigiendo...</p>
</div>

<script>
setTimeout(() => {
    window.location.href = "'.$redirect.'";
}, 1500);
</script>

</body>
</html>
';

    exit;
}
?>