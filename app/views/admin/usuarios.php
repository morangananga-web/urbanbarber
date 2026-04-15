<?php
require_once(__DIR__.'/../../../includes/auth.php');
requireRole('admin');
require_once(__DIR__.'/../../../includes/conexion.php');

// 🔥 TRAER USUARIOS CON ROL
$usuarios = $conn->query("
SELECT id, nombre, email, rol 
FROM usuarios
");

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

/* 🔥 BADGES */
.badge{
padding:6px 10px;
border-radius:8px;
font-size:12px;
}

.cliente{background:#3b82f6;}
.barbero{background:#22c55e;}
.admin{background:#ef4444;}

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

<h2>👤 Usuarios</h2>

<div class="card">

<table class="table">
<tr>
<th>ID</th>
<th>Nombre</th>
<th>Email</th>
<th>Rol</th>
<th>Acciones</th>
</tr>

<?php while($u = $usuarios->fetch_assoc()): ?>
<tr>
<td><?= $u['id'] ?></td>
<td><?= $u['nombre'] ?></td>
<td><?= $u['email'] ?></td>

<td>
<span class="badge <?= $u['rol'] ?>">
<?= ucfirst($u['rol']) ?>
</span>
</td>

<td>
<a href="editar_usuario.php?id=<?= $u['id'] ?>" class="btn btn-edit">Editar</a>
<button onclick="eliminar(<?= $u['id'] ?>)" class="btn btn-delete">Eliminar</button>
</td>
</tr>
<?php endwhile; ?>

</table>

</div>
</div>

<script>
function eliminar(id){
if(confirm('¿Eliminar usuario?')){
location='eliminar_usuario.php?id='+id;
}
}
</script>