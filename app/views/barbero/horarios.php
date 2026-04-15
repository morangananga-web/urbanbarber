<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

requireRole(['owner','chain_owner','super_admin']);

$barberia_id = $_SESSION['barberia_id'] ?? 0;
if(!$barberia_id) die("❌ No hay barbería asignada");

/* BARBEROS */
$stmt = $conn->prepare("
    SELECT b.id, u.nombre
    FROM barberos b
    JOIN usuarios u ON b.usuario_id = u.id
    WHERE b.barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$barberos = $stmt->get_result();

$barbero_id = $_GET['barbero'] ?? 0;

if(!$barbero_id){
    $tmp = $conn->query("SELECT id FROM barberos WHERE barberia_id=$barberia_id LIMIT 1")->fetch_assoc();
    $barbero_id = $tmp['id'] ?? 0;
}

/* ELIMINAR */
if(isset($_GET['del'])){
    $id = (int)$_GET['del'];
    $conn->query("DELETE FROM horarios WHERE id=$id AND barberia_id=$barberia_id");
    echo json_encode(["success"=>true]); exit;
}

if(isset($_GET['del_bloqueo'])){
    $id = (int)$_GET['del_bloqueo'];
    $conn->query("DELETE FROM bloqueos WHERE id=$id AND barberia_id=$barberia_id");
    echo json_encode(["success"=>true]); exit;
}

/* GUARDAR HORARIOS */
if(($_POST['tipo'] ?? '') == "horario"){
    foreach($_POST['dias'] ?? [] as $d){
        $stmt = $conn->prepare("
            INSERT INTO horarios(barbero_id,barberia_id,dia_semana,hora_inicio,hora_fin)
            VALUES(?,?,?, ?, ?)
        ");
        $stmt->bind_param("iisss",$barbero_id,$barberia_id,$d,$_POST['desde'],$_POST['hasta']);
        $stmt->execute();
    }

    echo json_encode(["success"=>true,"message"=>"Horario guardado"]);
    exit;
}

/* VACACIONES */
if(($_POST['tipo'] ?? '') == "vacaciones"){
    $stmt = $conn->prepare("
        INSERT INTO bloqueos(barbero_id,barberia_id,fecha_inicio,fecha_fin,motivo)
        VALUES(?,?,?,?,?)
    ");
    $stmt->bind_param("iisss",$barbero_id,$barberia_id,$_POST['vac_desde'],$_POST['vac_hasta'],$_POST['motivo']);
    $stmt->execute();

    echo json_encode(["success"=>true,"message"=>"Bloqueo guardado"]);
    exit;
}

/* DATA */
$horarios = $conn->query("SELECT * FROM horarios WHERE barbero_id=$barbero_id");
$bloqueos = $conn->query("SELECT * FROM bloqueos WHERE barbero_id=$barbero_id");

/* FECHAS REALES */
function nextDateFromDay($dayName){
    $map = [
        'Lunes'=>'Monday',
        'Martes'=>'Tuesday',
        'Miércoles'=>'Wednesday',
        'Jueves'=>'Thursday',
        'Viernes'=>'Friday',
        'Sábado'=>'Saturday',
        'Domingo'=>'Sunday'
    ];

    $today = new DateTime();
    $target = $map[$dayName] ?? null;
    if(!$target) return null;

    $date = new DateTime("next $target");

    if($date < $today){
        $date = new DateTime($target);
    }

    return $date;
}

ob_start();
?>

<!-- HEADER -->
<div class="header">
    <div>
        <h2>⏰ Horarios</h2>
        <p>Gestioná disponibilidad del staff</p>
    </div>

    <form method="GET">
        <select name="barbero" onchange="this.form.submit()">
            <?php while($b=$barberos->fetch_assoc()): ?>
                <option value="<?= $b['id'] ?>" <?= $b['id']==$barbero_id?'selected':'' ?>>
                    <?= htmlspecialchars($b['nombre']) ?>
                </option>
            <?php endwhile; ?>
        </select>
    </form>
</div>

<!-- GRID -->
<div class="grid">

    <div class="card">
        <h3>📅 Configurar horarios</h3>
        <p class="sub">Seleccioná días y rango horario</p>

        <form id="formHorario">
            <input type="hidden" name="tipo" value="horario">

            <div class="dias">
                <?php
                $dias=['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
                foreach($dias as $d){
                    echo "
                    <label class='day'>
                        <input type='checkbox' name='dias[]' value='$d'>
                        <span>$d</span>
                    </label>";
                }
                ?>
            </div>

            <div class="row">
                <input type="time" name="desde" required>
                <input type="time" name="hasta" required>
            </div>

            <button class="btn green">💾 Guardar horarios</button>
        </form>
    </div>

    <div class="card danger">
        <h3>🌴 Bloqueos / Vacaciones</h3>
        <p class="sub">Bloqueá fechas sin disponibilidad</p>

        <form id="formVac">
            <input type="hidden" name="tipo" value="vacaciones">

            <input type="date" name="vac_desde" required>
            <input type="date" name="vac_hasta" required>
            <input type="text" name="motivo" placeholder="Motivo (opcional)">

            <button class="btn red">🚫 Bloquear fechas</button>
        </form>
    </div>

</div>

<!-- HORARIOS -->
<h3 class="section-title">📅 Horarios activos</h3>

<div class="list">
<?php while($h=$horarios->fetch_assoc()):

$fecha = nextDateFromDay($h['dia_semana']);
if(!$fecha) continue;
if($fecha < new DateTime()) continue;

$diaNum = $fecha->format('d');
?>

<div class="item">
    <div>
        <strong><?= $h['dia_semana'] . " " . $diaNum ?></strong>
        <span><?= $h['hora_inicio'] ?> - <?= $h['hora_fin'] ?></span>
    </div>
    <button onclick="del(<?= $h['id'] ?>)">✕</button>
</div>

<?php endwhile; ?>
</div>

<!-- BLOQUEOS -->
<h3 class="section-title">🚫 Bloqueos</h3>

<div class="list">
<?php while($b=$bloqueos->fetch_assoc()): ?>
<div class="item danger">
    <div>
        <strong><?= $b['fecha_inicio'] ?> → <?= $b['fecha_fin'] ?></strong>
        <span><?= htmlspecialchars($b['motivo']) ?></span>
    </div>
    <button onclick="delB(<?= $b['id'] ?>)">✕</button>
</div>
<?php endwhile; ?>
</div>

<!-- CHECK OVERLAY -->
<div id="checkOverlay" class="check-overlay">
    <div class="check-box">
        <div class="check-circle">✔</div>
        <div class="check-text" id="checkText">Guardado</div>
    </div>
</div>

<style>
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;}
.header p{color:#94a3b8;font-size:13px;}
select{padding:10px;border-radius:10px;background:#1e293b;color:white;border:none;}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;}
.card{background:#1e293b;padding:18px;border-radius:16px;color:white;}
.sub{font-size:12px;color:#94a3b8;margin-bottom:12px;}
.dias{display:grid;grid-template-columns:repeat(2,1fr);gap:8px;margin:15px 0;}
.day{display:flex;align-items:center;gap:8px;padding:10px;border-radius:10px;background:#0f172a;cursor:pointer;font-size:13px;}
input{width:100%;padding:10px;margin-bottom:10px;border-radius:10px;border:none;background:#0f172a;color:white;}
.btn{width:100%;padding:10px;border:none;border-radius:10px;cursor:pointer;font-weight:bold;}
.green{background:#22c55e;color:black;}
.red{background:#ef4444;color:white;}
.list{display:flex;flex-direction:column;gap:10px;margin-top:10px;}
.item{display:flex;justify-content:space-between;align-items:center;background:#0f172a;padding:12px;border-radius:12px;}
.item span{display:block;font-size:12px;color:#94a3b8;}
.item button{background:#ef4444;border:none;color:white;padding:6px 10px;border-radius:8px;cursor:pointer;}
.card.danger{border:1px solid #7f1d1d;background:#2a0a0a;}
.item.danger{background:#3f0d0d;}

/* CHECK */
.check-overlay{
position:fixed;inset:0;
background:rgba(0,0,0,0.65);
display:flex;align-items:center;justify-content:center;
z-index:99999;
opacity:0;pointer-events:none;
transition:.25s;
backdrop-filter: blur(8px);
}

.check-overlay.show{
opacity:1;pointer-events:auto;
}

.check-box{
background:#0f172a;
border:1px solid #1f2a44;
padding:45px 55px;
border-radius:22px;
text-align:center;
animation:pop .3s ease;
}

.check-circle{
width:90px;height:90px;
border-radius:50%;
background:#22c55e;
display:flex;align-items:center;justify-content:center;
margin:auto;
font-size:48px;
color:black;
animation:zoom .3s ease;
}

.check-text{
margin-top:18px;
font-size:18px;
font-weight:600;
color:white;
}

@keyframes pop{from{transform:scale(.7)}to{transform:scale(1)}}
@keyframes zoom{from{transform:scale(0)}to{transform:scale(1)}}
</style>

<script>

formHorario.onsubmit=async e=>{
e.preventDefault();
let r=await fetch('',{method:'POST',body:new FormData(e.target)});
let d=await r.json();

document.getElementById("checkText").innerText = d.message;
document.getElementById("checkOverlay").classList.add("show");

setTimeout(()=>{
document.getElementById("checkOverlay").classList.remove("show");
location.reload();
},1500);
}

formVac.onsubmit=async e=>{
e.preventDefault();
let r=await fetch('',{method:'POST',body:new FormData(e.target)});
let d=await r.json();

document.getElementById("checkText").innerText = d.message;
document.getElementById("checkOverlay").classList.add("show");

setTimeout(()=>{
document.getElementById("checkOverlay").classList.remove("show");
location.reload();
},1500);
}

function del(id){
fetch('?barbero=<?= $barbero_id ?>&del='+id).then(()=>location.reload());
}

function delB(id){
fetch('?barbero=<?= $barbero_id ?>&del_bloqueo='+id).then(()=>location.reload());
}

</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>