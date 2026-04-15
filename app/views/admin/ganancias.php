<?php
require_once(__DIR__.'/../../../includes/auth.php');
requireRole('admin');
require_once(__DIR__.'/../../../includes/conexion.php');

$g = $conn->query("
SELECT DATE(fecha) dia, SUM(precio) total
FROM turnos WHERE estado='completado'
GROUP BY dia
");

include('layout/sidebar.php');
?>

<style>
.container{margin-left:260px;padding:20px;}
@media(max-width:768px){.container{margin-left:0;}}

.card{background:#0f172a;padding:15px;border-radius:12px;margin-bottom:20px;}
.table{width:100%;border-collapse:collapse;}
.table th,.table td{padding:12px;border-bottom:1px solid #1e293b;text-align:center;}
.table tr:hover{background:#1e293b;}

.btn{padding:6px 10px;border:none;border-radius:6px;cursor:pointer;}
.btn-edit{background:#3b82f6;}
.btn-delete{background:#ef4444;}
.btn-save{background:#22c55e;}

.stats{display:flex;gap:15px;margin-bottom:20px;}
.stat{flex:1;background:#0f172a;padding:15px;border-radius:10px;text-align:center;}

.badge{padding:5px 10px;border-radius:8px;font-size:12px;}
.pendiente{background:#f59e0b;}
.confirmado{background:#3b82f6;}
.completado{background:#22c55e;}
.cancelado{background:#ef4444;}
</style>

<div class="container">
<h2>Ganancias</h2>

<div class="card">
<table class="table">
<tr><th>Día</th><th>Total</th></tr>

<?php while($r=$g->fetch_assoc()): ?>
<tr>
<td><?= $r['dia'] ?></td>
<td>$<?= $r['total'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>