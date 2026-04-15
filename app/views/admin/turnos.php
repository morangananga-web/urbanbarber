<?php
require_once(__DIR__.'/../../../includes/auth.php');
requireRole('admin');
require_once(__DIR__.'/../../../includes/conexion.php');

// 🔥 CONSULTA PRO CORRECTA
$turnos = $conn->query("
SELECT 
    t.*,
    u.nombre AS cliente,
    ub.nombre AS barbero,
    s.nombre AS servicio
FROM turnos t
LEFT JOIN usuarios u ON t.cliente_id = u.id
LEFT JOIN barberos b ON t.barbero_id = b.id
LEFT JOIN usuarios ub ON b.usuario_id = ub.id
LEFT JOIN servicios s ON t.servicio_id = s.id
ORDER BY t.id DESC
");

include('layout/sidebar.php');
?>

<style>
.container{
margin-left:260px;
padding:30px;
max-width:1200px;
margin-right:auto;
}

@media(max-width:768px){
.container{margin-left:0;}
}

.card{
background:#0f172a;
padding:20px;
border-radius:14px;
}

.table{
width:100%;
border-collapse:collapse;
}

.table th,.table td{
padding:12px;
border-bottom:1px solid #1e293b;
text-align:center;
}

.badge{
padding:5px 10px;
border-radius:8px;
font-size:12px;
}

.pendiente{background:#f59e0b;}
.confirmado{background:#3b82f6;}
.completado{background:#22c55e;}
.cancelado{background:#ef4444;}
</style>

<div class="container">

<h2>📅 Turnos</h2>

<div class="card">

<table class="table">
<tr>
<th>ID</th>
<th>Cliente</th>
<th>Barbero</th>
<th>Servicio</th>
<th>Fecha</th>
<th>Hora</th>
<th>Estado</th>
<th>Precio</th>
</tr>

<?php while($t = $turnos->fetch_assoc()): ?>
<tr>
<td><?= $t['id'] ?></td>
<td><?= $t['cliente'] ?? '—' ?></td>
<td><?= $t['barbero'] ?? '—' ?></td>
<td><?= $t['servicio'] ?? '—' ?></td>
<td><?= $t['fecha'] ?></td>
<td><?= $t['hora'] ?></td>
<td>
<span class="badge <?= $t['estado'] ?>">
<?= $t['estado'] ?>
</span>
</td>
<td>$<?= $t['precio'] ?? 0 ?></td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>