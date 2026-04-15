<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

date_default_timezone_set('America/Argentina/Buenos_Aires');

$id_cliente = $_SESSION['usuario_id'];

$turnos = $conn->query("
SELECT 
    t.*,
    s.nombre as servicio,
    b.nombre as barberia
FROM turnos t
JOIN servicios s ON t.servicio_id = s.id
JOIN barberias b ON t.barberia_id = b.id
WHERE t.cliente_id = $id_cliente
ORDER BY t.fecha DESC, t.hora DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mis Turnos</title>

<style>
body{
    margin:0;
    background:#0f172a;
    color:white;
    font-family:system-ui;
}

/* HEADER */
.header{
    padding:15px;
    background:#020617;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.header a{
    color:#ef4444;
    text-decoration:none;
}

/* CONTENEDOR */
.container{
    max-width:800px;
    margin:auto;
    padding:20px;
}

/* TITULO */
h2{
    margin-bottom:20px;
}

/* CARD */
.card{
    background:#1e293b;
    padding:18px;
    border-radius:16px;
    margin-bottom:15px;
    transition:.2s;
    box-shadow:0 4px 15px rgba(0,0,0,0.4);
}

.card:hover{
    transform:translateY(-2px);
}

/* INFO */
.info{
    margin-bottom:10px;
}

.info h3{
    margin:0;
    font-size:18px;
}

.info p{
    margin:4px 0;
    color:#94a3b8;
    font-size:14px;
}

/* BADGE */
.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:10px;
    font-size:12px;
}

/* BOTONES */
.actions{
    margin-top:10px;
    display:flex;
    gap:10px;
    flex-wrap:wrap;
}

.btn{
    padding:8px 12px;
    border-radius:8px;
    border:none;
    cursor:pointer;
    font-size:13px;
}

.review{
    background:#22c55e;
    color:#0b1220;
}

/* EMPTY */
.empty{
    text-align:center;
    margin-top:60px;
    color:#94a3b8;
}

/* MODAL */
.modal-bg{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.6);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:999;
}

.modal{
    background:#0f172a;
    padding:20px;
    border-radius:16px;
    width:90%;
    max-width:350px;
    border:1px solid #334155;
}

/* STARS */
.stars{
    display:flex;
    justify-content:center;
    gap:5px;
    margin:10px 0;
}

.stars span{
    font-size:28px;
    cursor:pointer;
    color:#334155;
}

.stars span.active{
    color:#facc15;
}

/* TEXTAREA */
textarea{
    width:100%;
    margin-top:10px;
    background:#111827;
    color:white;
    border-radius:10px;
    padding:10px;
    border:none;
}

/* RESPONSIVE */
@media(max-width:500px){
    .info h3{font-size:16px;}
}
</style>
</head>

<body>

<div class="header">
    <b>💈 UrbanBarber</b>
    <a href="dashboard.php">⬅ Volver</a>
</div>

<div class="container">

<h2>📋 Mis Turnos</h2>

<?php if($turnos->num_rows > 0): ?>

<?php while($t = $turnos->fetch_assoc()): ?>

<?php
$estado = strtolower($t['estado']);

$color = "#64748b";
if($estado=="pendiente") $color="#facc15";
if($estado=="confirmado") $color="#22c55e";
if($estado=="cancelado") $color="#ef4444";
if($estado=="completado") $color="#3b82f6";

$puede_calificar = ($estado === 'completado');
?>

<div class="card">

<div class="info">
    <h3>💇 <?= $t['servicio'] ?></h3>
    <p>📍 <?= $t['barberia'] ?></p>
    <p>📅 <?= date("d/m/Y", strtotime($t['fecha'])) ?> - ⏰ <?= $t['hora'] ?></p>
</div>

<span class="badge" style="background:<?= $color ?>">
    <?= ucfirst($estado) ?>
</span>

<?php if($puede_calificar): ?>
<div class="actions">
    <button class="btn review"
    onclick="openReview(<?= $t['id'] ?>, <?= $t['barberia_id'] ?>)">
        ⭐ Calificar
    </button>
</div>
<?php endif; ?>

</div>

<?php endwhile; ?>

<?php else: ?>

<div class="empty">
    <h3>📭 No tenés turnos todavía</h3>
</div>

<?php endif; ?>

</div>

<!-- MODAL -->
<div class="modal-bg" id="modal">
<div class="modal">

<h3 style="text-align:center;">⭐ Calificar servicio</h3>

<div class="stars" id="stars">
<span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
</div>

<textarea id="comentario" placeholder="Dejá tu opinión..."></textarea>

<div class="actions" style="justify-content:center;">
<button class="btn review" onclick="sendReview()">Enviar</button>
<button class="btn" onclick="closeReview()">Cerrar</button>
</div>

</div>
</div>

<script>

let rating = 0;
let turno_id = null;
let barberia_id = null;

function openReview(turno, barberia){
    turno_id = turno;
    barberia_id = barberia;
    document.getElementById("modal").style.display="flex";
}

function closeReview(){
    document.getElementById("modal").style.display="none";
}

/* STARS */
document.querySelectorAll("#stars span").forEach((s,i)=>{
    s.onclick=()=>{
        rating=i+1;
        document.querySelectorAll("#stars span").forEach((x,j)=>{
            x.classList.toggle("active", j < rating);
        });
    };
});

/* ENVIAR */
async function sendReview(){

    if(!rating){
        alert("Seleccioná estrellas");
        return;
    }

    const res = await fetch("../../../api/reviews/guardar.php",{
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify({
            turno_id,
            barberia_id,
            rating,
            comentario:document.getElementById("comentario").value
        })
    });

    const data = await res.json();

    if(data.ok){
        alert("Review enviada");
        location.reload();
    }else{
        alert(data.error);
    }
}

</script>

</body>
</html>