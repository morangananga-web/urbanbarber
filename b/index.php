<?php
require_once(__DIR__ . '/../includes/conexion.php');

$slug = $_GET['slug'] ?? '';

$stmt = $conn->prepare("SELECT * FROM barberias WHERE slug=? LIMIT 1");
$stmt->bind_param("s", $slug);
$stmt->execute();
$barberia = $stmt->get_result()->fetch_assoc();

if(!$barberia){
    die("Barbería no encontrada");
}

$barberia_id = $barberia['id'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title><?= htmlspecialchars($barberia['nombre']) ?></title>

<style>
*{box-sizing:border-box;}

body{
    margin:0;
    font-family:system-ui;
    background:#020617;
    color:white;
}

/* HEADER */
.header{
    position:relative;
    height:240px;
    background:url('<?= $barberia['banner'] ?: '/urbanbarber/public/logo.png' ?>') center/cover no-repeat;
}

.overlay{
    position:absolute;
    inset:0;
    background:linear-gradient(to top, rgba(2,6,23,1), rgba(0,0,0,0.2));
}

.info{
    position:absolute;
    bottom:15px;
    left:20px;
    display:flex;
    align-items:center;
    gap:15px;
}

.logo{
    width:70px;
    height:70px;
    border-radius:50%;
    object-fit:cover;
    border:3px solid white;
}

.info h2{
    margin:0;
    font-size:20px;
}

.info p{
    margin:2px 0;
    font-size:13px;
    color:#cbd5f5;
}

/* SECCIONES */
.section{
    padding:20px;
}

.section h3{
    margin-bottom:10px;
}

/* CARDS */
.cards{
    display:flex;
    gap:12px;
    overflow-x:auto;
    padding-bottom:5px;
}

.cards::-webkit-scrollbar{
    display:none;
}

.card{
    min-width:130px;
    background:#1e293b;
    padding:15px;
    border-radius:14px;
    cursor:pointer;
    text-align:center;
    transition:0.25s;
    border:1px solid transparent;
}

.card:hover{
    transform:translateY(-3px);
}

.card.active{
    background:#22c55e;
    border:1px solid #4ade80;
}

.card small{
    color:#94a3b8;
}

/* INPUT */
input{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:none;
    background:#0f172a;
    color:white;
    font-size:15px;
}

/* BOTON */
button{
    width:100%;
    padding:16px;
    background:#22c55e;
    border:none;
    border-radius:14px;
    color:white;
    font-weight:bold;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#16a34a;
}

/* EMPTY */
.empty{
    color:#94a3b8;
    font-size:14px;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="overlay"></div>

    <div class="info">
        <img class="logo" src="<?= $barberia['logo'] ?: '/urbanbarber/public/logo.png' ?>">
        <div>
            <h2><?= htmlspecialchars($barberia['nombre']) ?></h2>
            <p><?= htmlspecialchars($barberia['direccion'] ?? '') ?></p>
            <p><?= htmlspecialchars($barberia['telefono'] ?? '') ?></p>
        </div>
    </div>
</div>

<!-- SERVICIOS -->
<div class="section">
    <h3>✂️ Servicios</h3>
    <div class="cards" id="servicios"></div>
</div>

<!-- BARBEROS -->
<div class="section">
    <h3>💈 Barberos</h3>
    <div class="cards" id="barberos"></div>
</div>

<!-- FECHA -->
<div class="section">
    <h3>📅 Elegí fecha</h3>
    <input type="date" id="fecha">
</div>

<!-- HORARIOS -->
<div class="section">
    <h3>⏰ Horarios</h3>
    <div class="cards" id="horarios"></div>
</div>

<!-- BOTON -->
<div class="section">
    <button onclick="reservar()">Reservar turno</button>
</div>

<script>
let servicioSeleccionado = null;
let barberoSeleccionado = null;
let horaSeleccionada = null;
let fechaSeleccionada = null;

const barberia_id = <?= $barberia_id ?>;

/* SERVICIOS */
fetch(`/urbanbarber/api/public_servicios.php?barberia_id=${barberia_id}`)
.then(r=>r.json())
.then(data=>{
    const cont = document.getElementById('servicios');

    if(data.length === 0){
        cont.innerHTML = "<div class='empty'>No hay servicios</div>";
        return;
    }

    data.forEach(s=>{
        const div = document.createElement('div');
        div.className = "card";
        div.innerHTML = `<b>${s.nombre}</b><br><small>$${s.precio}</small>`;

        div.onclick = ()=>{
            document.querySelectorAll('#servicios .card').forEach(e=>e.classList.remove('active'));
            div.classList.add('active');
            servicioSeleccionado = s.id;
            cargarHorarios();
        };

        cont.appendChild(div);
    });
});

/* BARBEROS */
fetch(`/urbanbarber/api/public_barberos.php?barberia_id=${barberia_id}`)
.then(r=>r.json())
.then(data=>{
    const cont = document.getElementById('barberos');

    if(data.length === 0){
        cont.innerHTML = "<div class='empty'>No hay barberos</div>";
        return;
    }

    data.forEach(b=>{
        const div = document.createElement('div');
        div.className = "card";
        div.innerHTML = `<b>${b.nombre || 'Barbero'}</b>`;

        div.onclick = ()=>{
            document.querySelectorAll('#barberos .card').forEach(e=>e.classList.remove('active'));
            div.classList.add('active');
            barberoSeleccionado = b.id;
            cargarHorarios();
        };

        cont.appendChild(div);
    });
});

/* FECHA */
document.getElementById('fecha').addEventListener('change', e=>{
    fechaSeleccionada = e.target.value;
    cargarHorarios();
});

/* HORARIOS */
function cargarHorarios(){

    if(!barberoSeleccionado || !servicioSeleccionado || !fechaSeleccionada) return;

    fetch(`/urbanbarber/api/turnos/disponibilidad.php?barbero_id=${barberoSeleccionado}&servicio_id=${servicioSeleccionado}&fecha=${fechaSeleccionada}`)
    .then(r=>r.json())
    .then(data=>{
        const cont = document.getElementById('horarios');
        cont.innerHTML = "";

        if(!data.success || data.horarios.length === 0){
            cont.innerHTML = "<div class='empty'>Sin horarios disponibles</div>";
            return;
        }

        data.horarios.forEach(h=>{
            const div = document.createElement('div');
            div.className = "card";
            div.innerText = h;

            div.onclick = ()=>{
                document.querySelectorAll('#horarios .card').forEach(e=>e.classList.remove('active'));
                div.classList.add('active');
                horaSeleccionada = h;
            };

            cont.appendChild(div);
        });
    });
}

/* RESERVAR */
async function reservar(){

    if(!servicioSeleccionado || !barberoSeleccionado || !horaSeleccionada || !fechaSeleccionada){
        alert("Completá todos los datos");
        return;
    }

    const res = await fetch('/urbanbarber/api/check_session.php');
    const session = await res.json();

    if(!session.logueado){

        localStorage.setItem("reserva_pendiente", JSON.stringify({
            barbero_id: barberoSeleccionado,
            servicio_id: servicioSeleccionado,
            fecha: fechaSeleccionada,
            hora: horaSeleccionada
        }));

        window.location.href = "/urbanbarber/login.php";
        return;
    }

    const formData = new FormData();
    formData.append("barbero_id", barberoSeleccionado);
    formData.append("servicio_id", servicioSeleccionado);
    formData.append("fecha", fechaSeleccionada);
    formData.append("hora", horaSeleccionada);

    const r = await fetch('/urbanbarber/api/turnos/reservar.php',{
        method:'POST',
        body:formData
    });

    const data = await r.json();

    if(data.success){
        alert("✅ Turno reservado");
        location.reload();
    }else{
        alert("❌ Error al reservar");
    }
}
</script>

</body>
</html>