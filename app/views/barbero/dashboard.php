<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

requireStaff();

$id_user = (int) $_SESSION['usuario_id'];

/* 🔥 BARBERÍA */
$stmt = $conn->prepare("
    SELECT 
        b.barberia_id AS id, 
        ba.nombre,
        ba.logo,
        ba.direccion,
        ba.telefono
    FROM barberos b
    JOIN barberias ba ON ba.id = b.barberia_id
    WHERE b.usuario_id = ? LIMIT 1
");
$stmt->bind_param("i",$id_user);
$stmt->execute();
$barberia = $stmt->get_result()->fetch_assoc();

$barberia_id = $barberia['id'] ?? 0;
$nombre_barberia = $barberia['nombre'] ?? "Sin barbería";
$logo = $barberia['logo'] ?? '';
$direccion = $barberia['direccion'] ?? '';
$telefono = $barberia['telefono'] ?? '';

/* 🔹 MÉTRICAS */
function getCount($conn,$sql,$id){
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc()['total'] ?? 0;
}

$barberos_activos = getCount($conn,"SELECT COUNT(*) total FROM barberos WHERE barberia_id=?",$barberia_id);

$servicios = getCount($conn,"
    SELECT COUNT(*) total
    FROM servicios s
    JOIN barberos b ON s.barbero_id=b.id
    WHERE b.barberia_id=?",$barberia_id);

$clientes = getCount($conn,"
    SELECT COUNT(DISTINCT cliente_id) total
    FROM turnos
    WHERE barberia_id=?",$barberia_id);

$stmt = $conn->prepare("
    SELECT IFNULL(SUM(precio),0) total
    FROM turnos
    WHERE barberia_id=? AND estado='completado'
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$ganancia = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* 🔹 PROMOS (CORRECTO SAAS) */
$stmt = $conn->prepare("
    SELECT COUNT(*) total 
    FROM promociones 
    WHERE barberia_id=? AND activo=1
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$promos = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

/* 🔹 TURNOS HOY */
$hoy = date('Y-m-d');

$stmt = $conn->prepare("
    SELECT t.id, t.fecha, t.hora, u.nombre AS cliente, s.nombre AS servicio, t.estado
    FROM turnos t
    JOIN usuarios u ON t.cliente_id=u.id
    JOIN servicios s ON t.servicio_id=s.id
    WHERE t.barberia_id=? AND t.fecha=?
    ORDER BY t.hora ASC
");
$stmt->bind_param("is",$barberia_id,$hoy);
$stmt->execute();
$turnos = $stmt->get_result();

/* 🔹 GRAFICA */
$labels=[]; $data=[];

for($i=6;$i>=0;$i--){
    $f = date('Y-m-d',strtotime("-$i days"));
    $labels[] = date('d/m',strtotime($f));

    $stmt=$conn->prepare("
        SELECT IFNULL(SUM(precio),0) total
        FROM turnos
        WHERE barberia_id=? AND fecha=? AND estado='completado'
    ");
    $stmt->bind_param("is",$barberia_id,$f);
    $stmt->execute();
    $data[] = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
}

ob_start();
?>

<!-- =========================
     HEADER BARBERÍA
========================= -->
<div class="header-barberia">

    <?php if($logo): ?>
        <img src="/urbanbarber/uploads/<?= $logo ?>" class="logo">
    <?php else: ?>
        <div class="logo fallback">💈</div>
    <?php endif; ?>

    <div>
        <h2><?= htmlspecialchars($nombre_barberia) ?></h2>
        <p>📍 <?= htmlspecialchars($direccion) ?><br>📞 <?= htmlspecialchars($telefono) ?></p>
    </div>

</div>

<h2>Dashboard</h2>

<!-- =========================
     CARDS
========================= -->
<div class="cards">

    <div class="card">
        <h3>$<?= number_format($ganancia,0,',','.') ?></h3>
        <p>Ganancia</p>
    </div>

    <div class="card">
        <h3><?= $servicios ?></h3>
        <p>Servicios</p>
    </div>

    <div class="card">
        <h3><?= $barberos_activos ?></h3>
        <p>Barberos</p>
    </div>

    <div class="card">
        <h3><?= $clientes ?></h3>
        <p>Clientes</p>
    </div>

    <div class="card">
        <h3><?= $promos ?></h3>
        <p>Promociones</p>
    </div>

</div>

<!-- =========================
     TURNOS
========================= -->
<h3>Turnos del día (<?= $hoy ?>)</h3>

<div class="table-card">

<table id="tablaTurnosDia">
<thead>
<tr>
<th>Hora</th><th>Cliente</th><th>Servicio</th><th>Estado</th>
</tr>
</thead>

<tbody>
<?php while($t=$turnos->fetch_assoc()): ?>
<tr>
<td><?= $t['hora'] ?></td>
<td><?= htmlspecialchars($t['cliente']) ?></td>
<td><?= htmlspecialchars($t['servicio']) ?></td>
<td>
<select>
<?php foreach(['pendiente','completado','cancelado'] as $e): ?>
<option <?= $t['estado']==$e?'selected':'' ?>><?= $e ?></option>
<?php endforeach; ?>
</select>
</td>
</tr>
<?php endwhile; ?>
</tbody>

</table>

</div>

<!-- =========================
     CHART
========================= -->
<div class="chart-box">
    <canvas id="chartGanancias"></canvas>
</div>

<style>

/* HEADER */
.header-barberia{
display:flex;
align-items:center;
gap:15px;
margin-bottom:20px;
}

.logo{
width:60px;
height:60px;
border-radius:12px;
object-fit:cover;
background:#334155;
display:flex;
align-items:center;
justify-content:center;
font-size:22px;
}

h2,h3{color:#fff;}

/* CARDS (MISMO ESTILO CLIENTES) */
.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
gap:15px;
margin-bottom:30px;
}

.card{
background:#1e293b;
padding:18px;
border-radius:16px;
text-align:center;
color:white;
box-shadow:0 5px 20px rgba(0,0,0,0.4);
transition:.2s;
}

.card:hover{
transform:translateY(-3px);
}

/* TABLE */
.table-card{
background:#1e293b;
padding:10px;
border-radius:16px;
overflow:auto;
}

table{
width:100%;
color:white;
border-collapse:collapse;
}

th,td{
padding:10px;
border-bottom:1px solid #334155;
}

select{
background:#0f172a;
color:white;
border:none;
padding:5px;
border-radius:8px;
}

/* CHART */
.chart-box{
margin-top:30px;
background:#1e293b;
padding:15px;
border-radius:16px;
}

/* MOBILE FIX */
@media(max-width:768px){

.cards{
grid-template-columns:1fr 1fr;
}

.table-card{
overflow-x:auto;
}

}

@media(max-width:480px){

.cards{
grid-template-columns:1fr;
}

}

</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chartGanancias'), {
    type:'line',
    data:{
        labels:<?= json_encode($labels) ?>,
        datasets:[{
            label:'Ganancias',
            data:<?= json_encode($data) ?>,
            fill:true
        }]
    }
});
</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>