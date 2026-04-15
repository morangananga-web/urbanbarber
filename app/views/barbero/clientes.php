<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

/* 🔐 SOLO OWNER */
requireRole(['owner','chain_owner','super_admin']);

$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* 🔥 CLIENTES DE TODA LA BARBERÍA */
$stmt = $conn->prepare("
    SELECT 
        c.id,
        c.nombre,
        c.email,
        COUNT(t.id) as visitas,
        SUM(t.precio) as total_gastado,
        MAX(t.fecha) as ultima_visita
    FROM turnos t
    JOIN usuarios c ON t.cliente_id = c.id
    WHERE t.barberia_id = ?
    GROUP BY c.id
    ORDER BY total_gastado DESC
");
$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$clientes = $stmt->get_result();

ob_start();
?>

<h2>👥 Clientes</h2>

<div class="top-bar">
    <p class="subtitle">Ranking de clientes de tu barbería</p>
</div>

<?php if($clientes->num_rows == 0): ?>
    <div class="empty">
        😴 Todavía no tenés clientes registrados
    </div>
<?php endif; ?>

<div class="clientes-grid">

<?php 
$rank = 1;
while($c = $clientes->fetch_assoc()): 
?>

<div class="cliente-card">

    <div class="left">

        <div class="avatar">
            <?= strtoupper(substr($c['nombre'],0,1)) ?>
        </div>

        <div class="info">
            <div class="nombre"><?= htmlspecialchars($c['nombre']) ?></div>
            <div class="email"><?= htmlspecialchars($c['email']) ?></div>

            <div class="stats">
                🔁 <?= $c['visitas'] ?> visitas  
                • 💰 $<?= number_format($c['total_gastado'],0,',','.') ?>
            </div>

            <div class="ultima">
                🗓️ Última visita: <?= $c['ultima_visita'] ?? '-' ?>
            </div>

        </div>

    </div>

    <div class="right">

        <div class="rank">#<?= $rank ?></div>

        <?php if($rank <= 3): ?>
            <div class="badge top">🔥 Top</div>
        <?php endif; ?>

    </div>

</div>

<?php 
$rank++;
endwhile; 
?>

</div>

<style>
.top-bar{
margin-bottom:20px;
}

.subtitle{
color:#94a3b8;
font-size:14px;
}

.empty{
background:#1e293b;
padding:20px;
border-radius:12px;
text-align:center;
color:#94a3b8;
}

/* GRID */
.clientes-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:15px;
}

/* CARD */
.cliente-card{
background:#1e293b;
border-radius:16px;
padding:15px;
display:flex;
justify-content:space-between;
align-items:center;
transition:.3s;
box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

.cliente-card:hover{
transform:translateY(-3px);
}

/* LEFT */
.left{
display:flex;
gap:12px;
align-items:center;
}

.avatar{
width:45px;
height:45px;
border-radius:50%;
background:#22c55e;
color:black;
display:flex;
align-items:center;
justify-content:center;
font-weight:bold;
}

.info{
display:flex;
flex-direction:column;
gap:3px;
}

.nombre{
font-weight:bold;
font-size:16px;
}

.email{
font-size:12px;
color:#94a3b8;
}

.stats{
font-size:13px;
color:#cbd5f5;
}

.ultima{
font-size:12px;
color:#64748b;
}

/* RIGHT */
.right{
display:flex;
flex-direction:column;
align-items:flex-end;
gap:5px;
}

.rank{
font-size:18px;
font-weight:bold;
color:#22c55e;
}

.badge.top{
background:#f59e0b;
color:black;
padding:5px 8px;
border-radius:8px;
font-size:12px;
}

/* MOBILE */
@media(max-width:600px){
.cliente-card{
flex-direction:column;
align-items:flex-start;
gap:10px;
}
.right{
align-self:flex-end;
}
}
</style>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>