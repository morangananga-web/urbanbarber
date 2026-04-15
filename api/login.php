<?php
session_start();
require_once __DIR__ . '/../includes/conexion.php';

header('Content-Type: application/json');

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'message' => 'Completa todos los campos'
    ]);
    exit;
}

/* 🔍 BUSCAR USUARIO */
$stmt = $conn->prepare("
    SELECT id, nombre, email, password, rol, barberia_id
    FROM usuarios
    WHERE email = ?
    LIMIT 1
");

$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows !== 1) {
    echo json_encode([
        'success' => false,
        'message' => 'Credenciales incorrectas'
    ]);
    exit;
}

$user = $res->fetch_assoc();

/* 🔐 VALIDAR PASSWORD */
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Credenciales incorrectas'
    ]);
    exit;
}

/* 🔁 NORMALIZAR ROLES (CLAVE SAAS) */
switch ($user['rol']) {
    case 'admin_global':
        $rol = 'super_admin';
        break;
    case 'admin':
        $rol = 'owner';
        break;
    case 'barbero':
        $rol = 'staff';
        break;
    default:
        $rol = $user['rol']; // cliente u otros
}

/* 🔐 SESSION SEGURA */
session_regenerate_id(true);

$_SESSION['usuario_id'] = $user['id'];
$_SESSION['user_id'] = $user['id']; // compatibilidad futura
$_SESSION['nombre'] = $user['nombre'];
$_SESSION['email'] = $user['email'];
$_SESSION['rol'] = $rol;

/* 🧠 CONTEXTO SAAS (TENANT) */
$_SESSION['barberia_id'] = $user['barberia_id'] ?? null;

/* 🔥 FLAGS ÚTILES */
$_SESSION['is_super_admin'] = ($rol === 'super_admin');
$_SESSION['is_owner'] = ($rol === 'owner' || $rol === 'chain_owner');
$_SESSION['is_staff'] = ($rol === 'staff');

/* 🚀 RESPUESTA */
echo json_encode([
    'success' => true,
    'user' => [
        'id' => $user['id'],
        'nombre' => $user['nombre'],
        'email' => $user['email'],
        'rol' => $rol,
        'barberia_id' => $user['barberia_id']
    ]
]);
exit;