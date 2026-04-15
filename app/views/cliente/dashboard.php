<?php
define('BASE_PATH', realpath(__DIR__ . '/../../..'));

require_once BASE_PATH . '/includes/conexion.php';
require_once BASE_PATH . '/includes/auth_saas.php';

requireCliente();

$cliente_id = $_SESSION['usuario_id'];
$nombre = $_SESSION['nombre'] ?? 'Usuario';

/* 🔥 TRAER BARBERIAS */
$barberias = $conn->query("
SELECT id, nombre, lat, lng, rating, total_reviews
FROM barberias 
WHERE lat IS NOT NULL AND lng IS NOT NULL
LIMIT 100
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Cliente</title>

<style>
body{
    margin:0;
    background:#0f172a;
    color:white;
    font-family:'Segoe UI', sans-serif;
}

.nav{
    padding:15px;
    background:#020617;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.top-actions{
    display:flex;
    justify-content:center;
    gap:10px;
    margin:15px;
}

.top-actions a{
    background:#1e293b;
    color:white;
    padding:12px 18px;
    border-radius:30px;
    text-decoration:none;
}

.list{
    padding:15px;
    display:flex;
    flex-direction:column;
    gap:12px;
}

.item{
    background:rgba(2,6,23,0.85);
    padding:15px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    cursor:pointer;
}

.stars{
    color:#facc15;
    font-size:14px;
}

.item .btn{
    background:#3b82f6;
    padding:8px 12px;
    border-radius:8px;
    color:white;
}

.bottom-card{
    position:fixed;
    bottom:-100%;
    left:0;
    width:100%;
    background:#111827;
    border-radius:20px 20px 0 0;
    padding:20px;
    transition:.3s;
}

.bottom-card.active{bottom:0;}

.close{
    position:absolute;
    right:15px;
    top:10px;
    cursor:pointer;
}

.btn{
    display:inline-block;
    margin-top:10px;
    margin-right:8px;
    background:#22c55e;
    color:black;
    padding:10px 14px;
    border-radius:12px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="nav">
<b>💈 UrbanBarber</b>
<a href="/urbanbarber/logout.php" style="color:red;">Salir</a>
</div>

<h2 style="padding:15px;">👋 Hola, <?= htmlspecialchars($nombre) ?></h2>

<div class="top-actions">
    <a href="reservar.php">📅 Reservar turno</a>
    <a href="mis_turnos.php">📋 Mis turnos</a>
</div>

<div class="list" id="lista"></div>

<!-- CARD -->
<div class="bottom-card" id="card">
    <span class="close" onclick="cerrarCard()">✖</span>
    <h3 id="cardNombre"></h3>
    <p id="cardInfo"></p>

    <a id="cardReservar" class="btn">📅 Reservar</a>
    <a id="cardIr" class="btn" target="_blank">📍 Ir ahora</a>
</div>

<script>

let barberias = <?= json_encode($barberias->fetch_all(MYSQLI_ASSOC)) ?>;
let userPos = null;

/* ⭐ ESTRELLAS */
function renderStars(rating){
    rating = parseFloat(rating) || 0;
    let full = Math.round(rating);
    let html = "";

    for(let i=1;i<=5;i++){
        html += i <= full ? "⭐" : "☆";
    }

    return html;
}

/* 📏 DISTANCIA */
function distancia(a,b){
    let R=6371;
    let dLat=(b.lat-a.lat)*Math.PI/180;
    let dLng=(b.lng-a.lng)*Math.PI/180;
    let c=Math.sin(dLat/2)**2 + Math.cos(a.lat*Math.PI/180)*Math.cos(b.lat*Math.PI/180)*Math.sin(dLng/2)**2;
    return R*2*Math.atan2(Math.sqrt(c),Math.sqrt(1-c));
}

/* 📍 UBICACIÓN */
navigator.geolocation.getCurrentPosition(pos=>{
    userPos = {
        lat:pos.coords.latitude,
        lng:pos.coords.longitude
    };
    cargar();
}, ()=>{
    alert("No se pudo obtener ubicación");
});

/* 🚀 CARGAR LISTA */
function cargar(){

    const lista = document.getElementById("lista");
    lista.innerHTML = "";

    barberias.forEach(b=>{
        b.dist = distancia(userPos,{
            lat:parseFloat(b.lat),
            lng:parseFloat(b.lng)
        });
    });

    barberias.sort((a,b)=>a.dist-b.dist);

    barberias.slice(0,10).forEach(b=>{

        const rating = parseFloat(b.rating) || 0;
        const reviews = b.total_reviews || 0;

        const div = document.createElement("div");
        div.className = "item";

        div.innerHTML = `
            <div>
                <b>${b.nombre}</b><br>

                ${
                    reviews > 0
                    ? `<span class="stars">${renderStars(rating)}</span>
                       <span style="color:#94a3b8">
                       ${rating.toFixed(1)} (${reviews})
                       </span>`
                    : `<span style="color:#64748b">
                       ⭐ Sin calificaciones
                       </span>`
                }
                <br>
                📏 ${b.dist.toFixed(1)} km
            </div>

            <span class="btn">Ver</span>
        `;

        div.onclick = ()=>mostrarCard(b);

        lista.appendChild(div);
    });
}

/* 💳 CARD */
function mostrarCard(b){

    const rating = parseFloat(b.rating) || 0;

    document.getElementById("cardNombre").innerText = b.nombre;

    document.getElementById("cardInfo").innerHTML = `
        ${renderStars(rating)}<br>
        ⭐ ${rating.toFixed(1)} (${b.total_reviews || 0})<br>
        📏 ${b.dist.toFixed(1)} km
    `;

    document.getElementById("cardReservar").href =
        "reservar.php?barberia_id=" + b.id;

    document.getElementById("cardIr").href =
        `https://www.google.com/maps/dir/?api=1&destination=${b.lat},${b.lng}`;

    document.getElementById("card").classList.add("active");
}

/* ❌ CERRAR */
function cerrarCard(){
    document.getElementById("card").classList.remove("active");
}

</script>

</body>
</html>