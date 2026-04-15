<?php
define('BASE_PATH', realpath(__DIR__ . '/../../..'));
define('BASE_URL', '/urbanbarber/app');

require_once BASE_PATH . '/includes/conexion.php';
require_once BASE_PATH . '/includes/auth.php';

requireRole('barbero');

$id_barbero = (int) $_SESSION['usuario_id'];

// 🔹 Barbería
$resB = $conn->query("SELECT barberia_id AS id FROM usuarios WHERE id = $id_barbero LIMIT 1");
$barberia = $resB->fetch_assoc();
$barberia_id = $barberia['id'] ?? 0;

// 🔹 Semana
$inicioSemana = date('Y-m-d', strtotime('monday this week'));
$dias = [];
for($i=0;$i<7;$i++){
    $dias[] = date('Y-m-d', strtotime("$inicioSemana +$i days"));
}

// 🔹 Bloqueos
$bloqueos = [];
$res = $conn->query("SELECT * FROM bloqueos WHERE barbero_id=$id_barbero AND barberia_id=$barberia_id");
while($b = $res->fetch_assoc()){
    for($d=strtotime($b['fecha_inicio']); $d<=strtotime($b['fecha_fin']); $d+=86400){
        $bloqueos[date('Y-m-d',$d)] = true;
    }
}

// 🔹 Horarios
$horariosMap = [];
$resH = $conn->query("SELECT dia_semana FROM horarios WHERE barbero_id=$id_barbero AND barberia_id=$barberia_id");
while($h = $resH->fetch_assoc()){
    $horariosMap[$h['dia_semana']] = true;
}

$diasNombre = ['Sunday'=>'Domingo','Monday'=>'Lunes','Tuesday'=>'Martes','Wednesday'=>'Miércoles',
'Thursday'=>'Jueves','Friday'=>'Viernes','Saturday'=>'Sábado'];

ob_start();
?>

<div class="wrap">
<h2>📅 Agenda PRO</h2>

<div class="grid-semana">
<?php foreach($dias as $fecha):
$diaEN = date('l', strtotime($fecha));
$diaES = $diasNombre[$diaEN];
$bloqueado = isset($bloqueos[$fecha]);
$sinHorario = !isset($horariosMap[$diaES]);
?>
<div class="card dia <?= $bloqueado ? 'bloqueado' : '' ?> <?= (!$bloqueado && $sinHorario) ? 'sin-horario' : '' ?>"
onclick="<?= ($bloqueado || $sinHorario) ? '' : "cargarDia('$fecha')" ?>">
    <div class="nombre"><?= $diaES ?></div>
    <div class="fecha"><?= date('d/m', strtotime($fecha)) ?></div>
    <?php if($bloqueado): ?>
        <span class="tag red">Cerrado</span>
    <?php elseif($sinHorario): ?>
        <span class="tag gray">Sin horario</span>
    <?php else: ?>
        <span class="tag blue">Activo</span>
    <?php endif; ?>
</div>
<?php endforeach; ?>
</div>

<div id="panelDia" class="panel">
<h3>Seleccioná un día</h3>
</div>
</div>

<style>
/* 🔹 Contenedor principal */
.wrap{max-width:1100px;margin:auto;padding:20px;font-family:sans-serif;color:white}

/* 🔹 Grid de la semana */
.grid-semana{display:grid;grid-template-columns:repeat(7,1fr);gap:15px}

/* 🔹 Tarjetas de días */
.dia{
    background:#1e293b;
    border:1px solid #334155;
    padding:15px;
    border-radius:12px;
    cursor:pointer;
    text-align:center;
    transition:.3s;
}
.dia:hover{transform:translateY(-3px); box-shadow:0 5px 15px rgba(0,0,0,0.3);}
.bloqueado{background:#2a0a0a; border-color:#7f1d1d; opacity:.7; cursor:not-allowed;}
.sin-horario{background:#111827; opacity:.7; cursor:not-allowed;}
.nombre{color:#38bdf8;font-weight:bold;margin-bottom:5px}
.fecha{font-size:18px; font-weight:600;}
.tag{display:inline-block;margin-top:5px;padding:3px 6px;border-radius:6px;font-size:12px;}
.blue{background:#1e3a8a}
.red{background:#7f1d1d}
.gray{background:#374151}

/* 🔹 Panel inferior */
.panel{
    margin-top:25px;
    padding:20px;
    background:#1e293b;
    border-radius:12px;
    border:1px solid #334155;
}

/* 🔹 Turnos dentro del panel */
.turno{display:inline-block;margin:5px;padding:8px 12px;background:#111827;border-radius:8px;cursor:pointer;transition:.2s;}
.turno:hover{background:#2563eb}
.reserva{background:#111827;padding:10px;margin:5px 0;border-radius:8px;border-left:4px solid #38bdf8;}
.btn{margin-top:10px;padding:8px 12px;background:#22c55e;border:none;border-radius:6px;cursor:pointer;color:white;}
.btn:hover{background:#16a34a}
</style>

<script>
async function cargarDia(fecha){
let panel = document.getElementById('panelDia');
panel.innerHTML = "Cargando...";
try{
let h = await fetch(`<?= BASE_URL ?>/api/obtener_horarios.php?barbero_id=<?= $id_barbero ?>&barberia_id=<?= $barberia_id ?>&fecha=${fecha}`);
let horarios = await h.json();

let r = await fetch(`<?= BASE_URL ?>/api/obtener_reservas.php?barbero_id=<?= $id_barbero ?>&barberia_id=<?= $barberia_id ?>&fecha=${fecha}`);
let reservas = await r.json();

let html = `<h3>${fecha}</h3>`;
html += `<button class="btn" onclick="bloquearDia('${fecha}')">🔒 Bloquear día</button>`;
html += `<h4>Reservas</h4>`;
if(reservas.length===0){ html += `<p>Sin reservas</p>` }else{ reservas.forEach(r=>{ html += `<div class="reserva">⏰ ${r.hora} - ${r.cliente}</div>` }); }
html += `<h4>Disponibles</h4>`;
if(horarios.length===0){ html += `<p>No hay horarios</p>` }else{ horarios.forEach(h=>{ html += `<div class="turno" onclick="crearReserva('${fecha}','${h}')">${h}</div>` }); }
panel.innerHTML = html;
}catch(e){ panel.innerHTML="❌ Error cargando datos"; console.error(e); }
}

async function crearReserva(fecha,hora){
let cliente = prompt("Nombre del cliente:");
if(!cliente) return;
await fetch(`<?= BASE_URL ?>/api/reservar_turno.php`,{
method:"POST",
headers:{'Content-Type':'application/json'},
body: JSON.stringify({barberia_id:<?= $barberia_id ?>,barbero_id:<?= $id_barbero ?>,fecha, hora, cliente})
});
cargarDia(fecha);
}

async function bloquearDia(fecha){
if(!confirm("Bloquear este día?")) return;
await fetch(`<?= BASE_URL ?>/api/bloquear_dia.php`,{
method:"POST",
headers:{'Content-Type':'application/json'},
body: JSON.stringify({barberia_id:<?= $barberia_id ?>, fecha})
});
location.reload();
}
</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>