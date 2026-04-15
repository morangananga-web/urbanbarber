
<?php
require_once('../../../includes/conexion.php');

$id = $_GET['id'];

$query = $conn->query("SELECT * FROM barberias WHERE id = $id");
$b = $query->fetch_assoc();
?>

<style>
body{background:#020617;color:white;font-family:sans-serif;}

.container{margin-left:260px;padding:20px;}
@media(max-width:768px){.container{margin-left:0;}}

.card{
background:#0f172a;
padding:15px;
border-radius:12px;
box-shadow:0 0 15px rgba(0,0,0,.3);
margin-bottom:20px;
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

.table tr:hover{background:#1e293b;}

.btn{
padding:6px 10px;
border:none;
border-radius:6px;
cursor:pointer;
}

.btn-edit{background:#3b82f6;}
.btn-delete{background:#ef4444;}
.btn-save{background:#22c55e;}

.stats{
display:flex;
gap:15px;
margin-bottom:20px;
}

.stat{
flex:1;
background:#0f172a;
padding:15px;
border-radius:10px;
text-align:center;
}
</style>

<?php include("layout/sidebar.php"); ?>

<div style="margin-left:270px;padding:30px;color:white;">

<h2>🔍 Detalle Barbería</h2>

<div style="background:#1e293b;padding:20px;border-radius:10px;">

<p><strong>ID:</strong> <?= $b['id'] ?></p>
<p><strong>Nombre:</strong> <?= $b['nombre'] ?></p>
<p><strong>Dirección:</strong> <?= $b['direccion'] ?></p>
<p><strong>Tipo:</strong> <?= $b['tipo'] ?></p>
<p><strong>Slug:</strong> <?= $b['slug'] ?></p>

</div>

</div>