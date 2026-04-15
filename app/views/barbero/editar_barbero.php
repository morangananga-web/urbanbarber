<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

/* 🔐 SOLO OWNER */
requireRole(['owner','chain_owner','super_admin']);

/* 🔥 BARBERÍA */
$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    header("Location: dashboard.php");
    exit;
}

/* 🔴 ELIMINAR */
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("SELECT usuario_id FROM barberos WHERE id=? AND barberia_id=?");
    $stmt->bind_param("ii",$id,$barberia_id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if($user){
        $conn->begin_transaction();

        try{
            $conn->query("DELETE FROM barberos WHERE id=$id");
            $conn->query("DELETE FROM usuarios WHERE id=".$user['usuario_id']);
            $conn->commit();
        } catch(Exception $e){
            $conn->rollback();
        }
    }

    header("Location: editar_barbero.php");
    exit;
}

/* 🟢 ACTUALIZAR */
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['update'])){
    $id = (int)$_POST['id'];
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);

    $stmt = $conn->prepare("
        UPDATE usuarios u
        JOIN barberos b ON u.id=b.usuario_id
        SET u.nombre=?, u.email=?, u.telefono=?
        WHERE b.id=? AND b.barberia_id=?
    ");
    $stmt->bind_param("sssii",$nombre,$email,$telefono,$id,$barberia_id);
    $stmt->execute();

    header("Location: editar_barbero.php?ok=1");
    exit;
}

/* 🔥 LISTA */
$stmt = $conn->prepare("
    SELECT b.id, u.nombre, u.email, u.telefono
    FROM barberos b
    JOIN usuarios u ON b.usuario_id=u.id
    WHERE b.barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$barberos = $stmt->get_result();

ob_start();
?>

<div class="card">

    <div class="top-bar">
        <h2>👨‍💼 Administrar Barberos</h2>
        <a href="agregar_barbero.php" class="btn btn-add">➕ Nuevo</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
            <?php while($b=$barberos->fetch_assoc()): ?>
            <tr>
                <form method="POST">
                    <td><input type="text" name="nombre" value="<?= htmlspecialchars($b['nombre']) ?>"></td>
                    <td><input type="email" name="email" value="<?= htmlspecialchars($b['email']) ?>"></td>
                    <td><input type="text" name="telefono" value="<?= htmlspecialchars($b['telefono']) ?>"></td>

                    <td class="acciones">
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">

                        <button class="btn btn-edit" name="update">Guardar</button>

                        <a href="editar_barbero.php?delete=<?= $b['id'] ?>" 
                           onclick="return confirm('¿Eliminar barbero?')" 
                           class="btn btn-delete">Eliminar</a>
                    </td>
                </form>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</div>

<style>
.top-bar{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.top-bar h2{color:#22c55e;}

.table-wrap{overflow-x:auto;}

table{width:100%;border-collapse:collapse;}

th,td{
padding:12px;
border-bottom:1px solid #1e293b;
text-align:center;
}

th{color:#94a3b8;}

input{
padding:8px;
border-radius:6px;
border:none;
background:#1e293b;
color:white;
width:100%;
}

.acciones{
display:flex;
gap:8px;
justify-content:center;
flex-wrap:wrap;
}
</style>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>