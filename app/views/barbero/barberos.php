<?php
require_once(__DIR__ . '/../../../includes/conexion.php');
require_once(__DIR__ . '/../../../includes/auth.php');

// 🔒 SOLO ADMIN (dueño)
requireRole('admin');

// ❌ quitar session_start() (ya está en auth.php)

// 🔥 usar barbería real (sin fallback peligroso)
$barberia_id = $_SESSION['barberia_id'];

if(!$barberia_id){
    die("Error: barbería no definida");
}

// 🔥 traer barberos + datos usuario SOLO de su barbería
$sql = "
SELECT b.id, b.telefono, u.nombre, u.email
FROM barberos b
JOIN usuarios u ON b.usuario_id = u.id
WHERE b.barberia_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Barberos</title>

<style>
body{
    background:#0f172a;
    font-family:'Segoe UI',sans-serif;
    margin:0;
    color:white;
}

.container{
    padding:20px;
    max-width:900px;
    margin:auto;
}

h2{
    margin-bottom:20px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(250px,1fr));
    gap:20px;
}

.card{
    background:#1e293b;
    border-radius:16px;
    padding:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.3);
    transition:.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.nombre{
    font-size:18px;
    font-weight:bold;
}

.email{
    font-size:13px;
    color:#94a3b8;
}

.telefono{
    margin-top:10px;
    font-size:14px;
}

.actions{
    margin-top:15px;
    display:flex;
    gap:10px;
}

.btn{
    flex:1;
    padding:8px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    font-size:12px;
}

.edit{
    background:#3b82f6;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
}

.add{
    margin-bottom:20px;
    display:inline-block;
    padding:10px 15px;
    background:#22c55e;
    border-radius:10px;
    text-decoration:none;
    color:white;
}
</style>
</head>

<body>

<div class="container">

<h2>💈 Barberos</h2>

<a href="agregar_barbero.php" class="add">➕ Nuevo Barbero</a>

<div class="grid">

<?php while($b = $result->fetch_assoc()): ?>

<div class="card">
    <div class="nombre"><?= $b['nombre'] ?></div>
    <div class="email"><?= $b['email'] ?></div>
    <div class="telefono">📞 <?= $b['telefono'] ?></div>

    <div class="actions">
        <a href="editar_barbero.php?id=<?= $b['id'] ?>">
            <button class="btn edit">Editar</button>
        </a>

        <a href="eliminar_barbero.php?id=<?= $b['id'] ?>" onclick="return confirm('Eliminar barbero?')">
            <button class="btn delete">Eliminar</button>
        </a>
    </div>
</div>

<?php endwhile; ?>

</div>

</div>

</body>
</html>