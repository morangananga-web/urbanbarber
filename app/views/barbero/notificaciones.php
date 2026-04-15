<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');
include("../../../includes/navbar.php");

$id = $_SESSION['usuario_id'];

$conn->query("
UPDATE notificaciones 
SET leido = 1 
WHERE usuario_id = $id
");

$notificaciones = $conn->query("
SELECT * FROM notificaciones
WHERE usuario_id = $id
ORDER BY fecha DESC
");
?>

<div style="min-height:100vh;background:#0f172a;padding:40px;color:white;">

<div style="max-width:700px;margin:auto;">

<h2>🔔 Notificaciones</h2>

<?php if($notificaciones->num_rows > 0): ?>

    <?php while($n = $notificaciones->fetch_assoc()): ?>

        <div style="
            background:<?= $n['leido'] ? '#1e293b' : '#334155' ?>;
            padding:15px;
            border-radius:12px;
            margin-bottom:10px;
        ">

            <p style="margin:0;"><?= $n['mensaje'] ?></p>

            <small style="color:#94a3b8;">
                <?= date("d/m/Y H:i", strtotime($n['fecha'])) ?>
            </small>

        </div>

    <?php endwhile; ?>

<?php else: ?>

    <p style="color:#94a3b8;">No hay notificaciones</p>

<?php endif; ?>

</div>

</div>