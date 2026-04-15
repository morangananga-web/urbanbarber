<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');

date_default_timezone_set('America/Argentina/Buenos_Aires');

$res = $conn->query("SELECT id, nombre FROM barberias");
$barberias = $res->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reservar turno</title>

<style>

:root{
    --bg1:#0b1220;
    --bg2:#0f172a;
    --card:#111c33;
    --stroke:#1f2a44;
    --primary:#22c55e;
    --text:#e5e7eb;
    --muted:#94a3b8;
}

body{
    margin:0;
    font-family: system-ui, -apple-system, Segoe UI, Roboto;
    background: radial-gradient(circle at top, var(--bg1), var(--bg2));
    color:var(--text);
}

/* HEADER FLEX */
.header{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:12px;
    margin-top:20px;
}

h2{
    margin:0;
    font-size:26px;
}

/* BOTÓN VOLVER */
.back-btn{
    text-decoration:none;
    padding:8px 12px;
    border-radius:12px;
    background:#0b1220;
    border:1px solid var(--stroke);
    color:var(--text);
    font-size:14px;
    transition:.2s;
}

.back-btn:hover{
    border-color:var(--primary);
    transform:scale(1.05);
}

.container{
    max-width:460px;
    margin:30px auto;
    padding:15px;
}

.card{
    background: rgba(17,28,51,0.85);
    border:1px solid var(--stroke);
    backdrop-filter: blur(10px);
    padding:22px;
    border-radius:18px;
    box-shadow: 0 20px 40px rgba(0,0,0,0.4);
}

select,input{
    width:100%;
    padding:14px;
    margin-top:10px;
    margin-bottom:14px;
    border-radius:12px;
    border:1px solid var(--stroke);
    background:#0b1220;
    color:var(--text);
}

/* HORARIOS */
#horarios{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:10px;
    margin-top:10px;
}

.hora-btn{
    background:#0b1220;
    border:1px solid var(--stroke);
    padding:10px;
    border-radius:12px;
    color:var(--text);
    cursor:pointer;
    transition:.2s;
}

.hora-btn:hover{
    transform:scale(1.05);
    border-color:var(--primary);
}

.hora-btn.active{
    background:var(--primary);
    color:#000;
    font-weight:bold;
}

.hora-btn.locked{
    background:#1f2937;
    color:#6b7280;
    cursor:not-allowed;
    opacity:0.5;
    transform:none !important;
}

.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#22c55e,#16a34a);
    color:#000;
    font-weight:800;
    cursor:pointer;
    margin-top:15px;
}

/* TOAST */
.toast-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.65);
    display:flex;
    align-items:center;
    justify-content:center;
    z-index:99999;
    opacity:0;
    pointer-events:none;
    transition:.25s;
    backdrop-filter: blur(8px);
}

.toast-overlay.show{
    opacity:1;
    pointer-events:auto;
}

.toast-box{
    background:#0f172a;
    border:1px solid #1f2a44;
    padding:45px 55px;
    border-radius:22px;
    text-align:center;
}

.toast-icon{
    width:90px;
    height:90px;
    border-radius:50%;
    background:#22c55e;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    font-size:48px;
    font-weight:bold;
    color:black;
}

.toast-text{
    margin-top:18px;
    font-size:18px;
    font-weight:600;
    color:white;
}

</style>
</head>

<body>

<!-- HEADER CON BOTÓN A LA IZQUIERDA -->
<div class="header">
    <a class="back-btn" href="javascript:history.back()">⬅ Volver</a>
    <h2>📅 Reservar turno</h2>
</div>

<div class="container">

<div class="card">

<form id="formReserva">

<select name="barberia_id" id="barberia" required>
<option value="">Seleccioná barbería</option>
<?php foreach($barberias as $b): ?>
<option value="<?= $b['id'] ?>"><?= $b['nombre'] ?></option>
<?php endforeach; ?>
</select>

<select name="barbero_id" id="barbero" required>
<option value="">Seleccioná barbero</option>
</select>

<select name="servicio_id" id="servicio" required>
<option value="">Seleccioná servicio</option>
</select>

<input type="date" name="fecha" id="fecha" required>

<div id="horarios"></div>

<input type="hidden" name="hora" id="hora">

<button class="btn">Reservar turno</button>

</form>

</div>
</div>

<div class="toast-overlay" id="overlay">
    <div class="toast-box">
        <div class="toast-icon">✔</div>
        <div class="toast-text" id="toastText">Turno reservado</div>
    </div>
</div>

<script>

const API = "../../../api";

function showToast(msg){
document.getElementById("toastText").innerText = msg;
const overlay = document.getElementById("overlay");
overlay.classList.add("show");

setTimeout(()=>{
overlay.classList.remove("show");
},2000);
}

barberia.onchange = async ()=>{
barbero.innerHTML = "<option>Cargando...</option>";
const res = await fetch(`${API}/barberos_por_barberia.php?id=${barberia.value}`);
const data = await res.json();

barbero.innerHTML = '<option value="">Seleccioná barbero</option>';
data.forEach(b=>{
barbero.innerHTML += `<option value="${b.id}">${b.nombre}</option>`;
});
};

barbero.onchange = async ()=>{
servicio.innerHTML = "<option>Cargando...</option>";
const res = await fetch(`${API}/servicios_por_barbero.php?id=${barbero.value}`);
const data = await res.json();

servicio.innerHTML = '<option value="">Seleccioná servicio</option>';
data.forEach(s=>{
servicio.innerHTML += `<option value="${s.id}">${s.nombre} - $${s.precio}</option>`;
});
};

fecha.onchange = async ()=>{
horarios.innerHTML = "Cargando...";
const res = await fetch(`${API}/obtener_horarios.php?barbero_id=${barbero.value}&barberia_id=${barberia.value}&fecha=${fecha.value}`);
const data = await res.json();

horarios.innerHTML = "";

if(!data || data.length === 0){
horarios.innerHTML = "No hay horarios";
return;
}

data.forEach(h=>{
const btn = document.createElement("button");
btn.type="button";
btn.className="hora-btn";
btn.textContent=h;

btn.onclick=()=>{
document.querySelectorAll(".hora-btn").forEach(b=>{
b.classList.remove("active");
b.classList.remove("locked");
});
btn.classList.add("active");
hora.value=h;
};

horarios.appendChild(btn);
});
};

formReserva.onsubmit = async e=>{
e.preventDefault();

if(!hora.value){
alert("Seleccioná horario");
return;
}

const res = await fetch("../../../api/turnos/reservar.php",{
method:"POST",
body:new FormData(formReserva)
});

const data = await res.json();

if(data.ok){
showToast(data.mensaje);

document.querySelectorAll(".hora-btn").forEach(btn=>{
if(btn.textContent === hora.value){
btn.classList.add("locked");
btn.disabled = true;
}
});

setTimeout(()=>location.href="mis_turnos.php",2200);

}else{
alert(data.mensaje || "Error");
}
};

</script>

</body>
</html>