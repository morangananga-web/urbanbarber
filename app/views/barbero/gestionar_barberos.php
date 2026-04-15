<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

/* 🔐 SOLO OWNER */
requireRole(['owner','chain_owner','super_admin']);

/* 🔥 BASE URL */
if(!defined('BASE_URL')){
    define('BASE_URL', '/urbanbarber/app/views/barbero/');
}

/* 🔥 BARBERIA */
$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* 🔥 NOMBRE BARBERÍA */
$stmt = $conn->prepare("SELECT nombre FROM barberias WHERE id=?");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$nombre_barberia = $stmt->get_result()->fetch_assoc()['nombre'] ?? "Sin barbería";

/* 🔥 LISTA BARBEROS */
$stmt = $conn->prepare("
    SELECT b.id, u.nombre, u.email 
    FROM barberos b
    JOIN usuarios u ON b.usuario_id = u.id
    WHERE b.barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$barberos = $stmt->get_result();

/* 🔹 VISTA */
ob_start();
?>

<div class="card">

    <div class="top-bar">
        <h2>🧠 Gestión de Barberos</h2>
    </div>

    <!-- 🔥 ACCIONES -->
    <div class="cards">

        <div class="card-action" onclick="location.href='agregar_barbero.php'">
            <h3>➕ Agregar Barbero</h3>
            <p>Sumar nuevo barbero</p>
        </div>

        <div class="card-action" onclick="location.href='editar_barbero.php'">
            <h3>✏️ Editar Barberos</h3>
            <p>Modificar o eliminar</p>
        </div>

        <div class="card-action" onclick="location.href='horarios.php'">
            <h3>⏰ Horarios</h3>
            <p>Configurar disponibilidad</p>
        </div>

        <div class="card-action" onclick="location.href='servicios.php'">
            <h3>✂️ Servicios</h3>
            <p>Asignar servicios</p>
        </div>

    </div>

    <!-- 🔥 TABLA -->
    <h3 style="margin-top:25px;">👨‍💼 Barberos de tu Barbería</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                <?php while($b = $barberos->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($b['nombre']) ?></td>
                    <td><?= htmlspecialchars($b['email']) ?></td>
                    <td class="acciones">

                        <a href="editar_barbero.php?id=<?= $b['id'] ?>" 
                           class="btn btn-edit">Editar</a>

                        <button class="btn btn-delete" 
                                onclick="eliminarBarbero(<?= $b['id'] ?>)">Eliminar</button>

                    </td>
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

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
gap:15px;
margin-bottom:20px;
}

.card-action{
background:#1e293b;
padding:20px;
border-radius:14px;
cursor:pointer;
transition:.3s;
text-align:center;
box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

.card-action:hover{
transform:translateY(-5px);
background:#22c55e;
color:#000;
}

.table-wrap{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #334155;
text-align:center;
}

th{color:#94a3b8;}

.acciones{
display:flex;
gap:8px;
justify-content:center;
flex-wrap:wrap;
}
</style>

<script>
function eliminarBarbero(id){
    if(confirm("¿Eliminar este barbero?")){
        fetch("<?= BASE_URL ?>eliminar_barbero.php",{
            method:"POST",
            headers:{"Content-Type":"application/x-www-form-urlencoded"},
            body:"id="+id
        }).then(()=>location.reload());
    }
}
</script>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>