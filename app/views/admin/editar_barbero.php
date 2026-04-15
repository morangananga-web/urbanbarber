
<?php
require_once(__DIR__ . '/../../../includes/auth.php');
requireRole('admin');
require_once(__DIR__ . '/../../../includes/conexion.php');

$id = $_GET['id'];

if($_POST){
    $nombre = $_POST['nombre'];
    $conn->query("UPDATE barberos SET nombre='$nombre' WHERE id=$id");
    header("Location: barberos.php");
}

$barbero = $conn->query("SELECT * FROM barberos WHERE id=$id")->fetch_assoc();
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

<form method="POST">
<input name="nombre" value="<?= $barbero['nombre'] ?>">
<button>Guardar</button>
</form>