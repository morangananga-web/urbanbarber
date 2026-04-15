<?php
require_once('../../../includes/conexion.php');
require_once('../../../includes/auth.php');
include("../../../includes/navbar.php");

$id = $_SESSION['usuario_id'];
$fecha = $_GET['fecha'] ?? date('Y-m-d');

// traer turnos
$stmt = $conn->prepare("
    SELECT t.*, s.nombre as servicio, s.duracion
    FROM turnos t
    JOIN servicios s ON t.servicio_id = s.id
    WHERE t.barbero_id = ? AND t.fecha = ?
    ORDER BY t.hora ASC
");
$stmt->bind_param("is", $id, $fecha);
$stmt->execute();
$turnos = $stmt->get_result();

$turnos_array = [];
while($t = $turnos->fetch_assoc()){
    $turnos_array[$t['hora']] = $t;
}

// rango horario base
$inicio = strtotime("09:00");
$fin = strtotime("20:00");
?>

<style>
body{
    background:#0f172a;
    color:white;
    font-family:sans-serif;
}

.container{
    max-width:900px;
    margin:auto;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.card{
    background:#1e293b;
    border-radius:16px;
    padding:15px;
    margin-bottom:10px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.libre{
    background:#111827;
    color:#64748b;
}

.ocupado{
    background:#22c55e;
    color:white;
}

.btn{
    padding:6px 10px;
    border:none;
    border-radius:8px;
    cursor:pointer;
    color:white;
}

.btn-cancel{
    background:#ef4444;
}
</style>

<div class="container">

<div class="header">
    <h2>📅 Agenda del día</h2>

    <form method="GET">
        <input type="date" name="fecha" value="<?= $fecha ?>" onchange="this.form.submit()">
    </form>
</div>

<?php

while($inicio < $fin){

    $hora = date("H:i", $inicio);

    if(isset($turnos_array[$hora])){

        $t = $turnos_array[$hora];

        echo "
        <div class='card ocupado'>
            <div>
                <strong>$hora</strong> - {$t['servicio']} ({$t['duracion']} min)
            </div>

            <div>
                <a href='cancelar_turno.php?id={$t['id']}' class='btn btn-cancel'>
                    Cancelar
                </a>
            </div>
        </div>
        ";

        // saltar duración
        $inicio = strtotime("+{$t['duracion']} minutes", $inicio);

    } else {

        echo "
        <div class='card libre'>
            <div>$hora - Libre</div>
        </div>
        ";

        $inicio = strtotime("+30 minutes", $inicio);
    }
}
?>

</div>