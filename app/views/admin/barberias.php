<?php
require_once(__DIR__.'/../../../includes/auth.php');
requireRole('admin');
require_once(__DIR__.'/../../../includes/conexion.php');

// 🔥 TRAER BARBERÍAS
$barberias = $conn->query("SELECT * FROM barberias");

include('layout/sidebar.php');
?>

<style>
.container{
margin-left:260px;
padding:30px;
max-width:1100px;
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

.btn{
padding:6px 10px;
border:none;
border-radius:6px;
cursor:pointer;
}

.btn-edit{background:#3b82f6;}
.btn-delete{background:#ef4444;}
</style>

<div class="container">

<h2>🏪 Barberías</h2>

<div class="card">

<table class="table">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Dirección</th>
<th>Acciones</th>
</tr>

<?php while($b = $barberias->fetch_assoc()): ?>
<tr>
<td><?= $b['id'] ?></td>
<td><?= $b['nombre'] ?></td>
<td><?= $b['direccion'] ?></td>
<td>
<a href="editar_barberia.php?id=<?= $b['id'] ?>" class="btn btn-edit">Editar</a>
<button onclick="eliminar(<?= $b['id'] ?>)" class="btn btn-delete">Eliminar</button>
</td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>

<script>
function eliminar(id){
if(confirm('¿Eliminar barbería?')){
location='eliminar_barberia.php?id='+id;
}
}
</script>