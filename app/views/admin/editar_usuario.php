
<?php
require_once(__DIR__.'/../../../includes/conexion.php');
$id=$_GET['id'];

if($_POST){
$conn->query("UPDATE usuarios SET nombre='{$_POST['nombre']}',email='{$_POST['email']}' WHERE id=$id");
header("Location: usuarios.php");
}

$u=$conn->query("SELECT * FROM usuarios WHERE id=$id")->fetch_assoc();
?>

<form method="POST">
<input name="nombre" value="<?= $u['nombre'] ?>">
<input name="email" value="<?= $u['email'] ?>">
<button class="btn btn-save">Guardar</button>
</form>