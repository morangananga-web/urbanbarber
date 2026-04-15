<?php
// 🔹 CONFIG GLOBAL
define('BASE_PATH', realpath(__DIR__ . '/../../..'));
define('BASE_URL', '/urbanbarber/app');

require_once BASE_PATH . '/includes/conexion.php';
require_once BASE_PATH . '/includes/auth.php';

requireRole('barbero');

$id_barbero = $_SESSION['usuario_id'];

// 🔹 Obtener barbería del barbero
$stmtBarberia = $conn->prepare("SELECT id, nombre FROM barberias WHERE barbero_id=? LIMIT 1");
$stmtBarberia->bind_param("i", $id_barbero);
$stmtBarberia->execute();
$barberia = $stmtBarberia->get_result()->fetch_assoc();
$barberia_id = $barberia['id'] ?? 0;

// 🔹 Variables por defecto
$id = $_GET['id'] ?? null;
$nombre = "";
$precio = "";
$duracion = "";

// 🔹 Obtener datos si es edición
if($id){
    $stmt = $conn->prepare("SELECT * FROM servicios WHERE id = ? AND barberia_id = ?");
    $stmt->bind_param("ii", $id, $barberia_id);
    $stmt->execute();
    $servicio = $stmt->get_result()->fetch_assoc();

    if($servicio){
        $nombre = $servicio['nombre'];
        $precio = $servicio['precio'];
        $duracion = $servicio['duracion'];
    }
}

// 🔹 Capturar contenido
ob_start();
?>

<div class="card">

    <div class="top-bar" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; flex-wrap:wrap; gap:10px;">
        <h2 style="color:#22c55e;">
            <?= $id ? '✏️ Editar Servicio' : '➕ Nuevo Servicio' ?>
        </h2>

        <a href="servicios.php" class="btn btn-edit">
            ← Volver
        </a>
    </div>

    <form method="POST" action="guardar_servicio.php" class="form-pro">

        <input type="hidden" name="id" value="<?= $id ?>">
        <input type="hidden" name="barberia_id" value="<?= $barberia_id ?>">

        <div class="input-group">
            <label>Nombre</label>
            <input type="text" name="nombre"
                   placeholder="Ej: Corte clásico"
                   value="<?= htmlspecialchars($nombre) ?>" required>
        </div>

        <div class="input-group">
            <label>Precio</label>
            <input type="number" name="precio"
                   placeholder="Ej: 3000"
                   value="<?= htmlspecialchars($precio) ?>" required>
        </div>

        <div class="input-group">
            <label>Duración (minutos)</label>
            <input type="number" name="duracion"
                   placeholder="Ej: 30"
                   value="<?= htmlspecialchars($duracion) ?>" required>
        </div>

        <button type="submit" class="btn btn-add btn-save">
            💾 Guardar Servicio
        </button>

    </form>
</div>

<style>
/* 🔹 FORM PRO */
.form-pro{
    display:flex;
    flex-direction:column;
    gap:15px;
}
.input-group{
    display:flex;
    flex-direction:column;
}
label{
    font-size:13px;
    color:#94a3b8;
    margin-bottom:5px;
}
/* 🔹 INPUTS MODERNOS */
input{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid transparent;
    background:#1e293b;
    color:#f1f5f9;
    font-size:14px;
    outline:none;
    transition:.3s;
}
input:focus{
    border:1px solid #3b82f6;
    box-shadow:0 0 10px rgba(59,130,246,0.3);
}
/* 🔹 BOTÓN GUARDAR */
.btn-save{
    width:100%;
    margin-top:10px;
    font-weight:bold;
    letter-spacing:0.5px;
}
/* 🔹 CARD CENTRADA */
.card{
    max-width:500px;
    margin:auto;
}
</style>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>