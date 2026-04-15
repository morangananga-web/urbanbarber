<?php
require_once("../includes/conexion.php");

$slug = $_GET["slug"] ?? "";

/* 🔐 BARBERÍA */
$stmt = $conn->prepare("SELECT * FROM barberias WHERE slug = ?");
$stmt->bind_param("s", $slug);
$stmt->execute();
$barberia = $stmt->get_result()->fetch_assoc();

if(!$barberia){
    die("❌ Barbería no encontrada");
}

$barberia_id = $barberia["id"];

/* 🔥 BARBEROS */
$stmt = $conn->prepare("
    SELECT b.id, u.nombre 
    FROM barberos b
    JOIN usuarios u ON u.id = b.usuario_id
    WHERE b.barberia_id = ?
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$barberos = $stmt->get_result();

/* 🔥 SERVICIOS */
$stmt = $conn->prepare("
    SELECT * FROM servicios 
    WHERE barberia_id = ?
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$servicios = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title><?= htmlspecialchars($barberia["nombre"]) ?></title>

<style>

body{
    margin:0;
    font-family:Arial;
    background:#0f172a;
    color:white;
}

/* HERO */
.hero{
    padding:25px;
    background:linear-gradient(135deg,#111827,#1e293b);
}

.hero h1{
    margin:0;
    font-size:24px;
}

.hero p{
    color:#94a3b8;
}

/* LAYOUT */
.container{
    padding:20px;
    display:flex;
    flex-direction:column;
    gap:20px;
}

/* BOX */
.box{
    background:#1e293b;
    padding:15px;
    border-radius:14px;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
    gap:10px;
}

/* CARD */
.card{
    background:#0f172a;
    padding:10px;
    border-radius:10px;
    cursor:pointer;
    transition:.2s;
}

.card:hover{
    transform:scale(1.03);
}

/* BUTTON */
.btn{
    background:#22c55e;
    color:black;
    padding:12px;
    border:none;
    border-radius:10px;
    width:100%;
    font-weight:bold;
    cursor:pointer;
}

/* SELECTED */
.selected{
    border:2px solid #22c55e;
}

.small{
    color:#94a3b8;
    font-size:12px;
}

</style>

</head>

<body>

<!-- HERO -->
<div class="hero">
    <h1><?= htmlspecialchars($barberia["nombre"]); ?></h1>
    <p>📍 <?= htmlspecialchars($barberia["direccion"]); ?></p>
</div>

<div class="container">

<!-- BARBEROS -->
<div class="box">
<h3>💈 Elegí tu barbero</h3>

<div class="grid" id="barberos">

<?php while($b = $barberos->fetch_assoc()): ?>
    <div class="card" onclick="selectBarbero(this, <?= $b['id'] ?>)">
        <strong><?= htmlspecialchars($b["nombre"]) ?></strong>
        <div class="small">Disponible</div>
    </div>
<?php endwhile; ?>

</div>
</div>

<!-- SERVICIOS -->
<div class="box">
<h3>✂️ Servicios</h3>

<div class="grid">

<?php while($s = $servicios->fetch_assoc()): ?>
    <div class="card">
        <strong><?= htmlspecialchars($s["nombre"]) ?></strong>
        <div class="small">$<?= $s["precio"] ?></div>
    </div>
<?php endwhile; ?>

</div>
</div>

<!-- BOTÓN -->
<button class="btn">
📅 Continuar a horarios
</button>

</div>

<script>

let barberoSeleccionado = null;

function selectBarbero(el, id){

    document.querySelectorAll('.card').forEach(c=>{
        c.classList.remove('selected');
    });

    el.classList.add('selected');

    barberoSeleccionado = id;
}

</script>

</body>
</html>