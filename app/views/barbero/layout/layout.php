<?php
if(!defined('BASE_URL')){
    define('BASE_URL', '/urbanbarber/app/views/barbero/');
}

require_once __DIR__ . '/../../../../includes/conexion.php';
require_once __DIR__ . '/../../../../includes/auth.php';

requireRole(['staff','owner','chain_owner','super_admin']);

// ID del barbero
$id_barbero = (int) $_SESSION['usuario_id'];

// 🔥 BARBERÍA DEL BARBERO
$stmt = $conn->prepare("
    SELECT b.barberia_id AS id, ba.nombre 
    FROM barberos b
    JOIN barberias ba ON ba.id = b.barberia_id
    WHERE b.usuario_id = ? LIMIT 1
");
$stmt->bind_param("i",$id_barbero);
$stmt->execute();
$barberia = $stmt->get_result()->fetch_assoc();
$barberia_id = $barberia['id'] ?? 0;
$nombre_barberia = $barberia['nombre'] ?? "Sin barbería";

// 🔹 MÉTRICAS
$stmt = $conn->prepare("SELECT COUNT(*) total FROM barberos WHERE barberia_id=?");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$barberos_activos = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt = $conn->prepare("
    SELECT COUNT(*) total
    FROM servicios s
    JOIN barberos b ON s.barbero_id=b.id
    WHERE b.barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$servicios = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt = $conn->prepare("
    SELECT COUNT(DISTINCT cliente_id) total
    FROM turnos t
    JOIN barberos b ON t.barbero_id=b.id
    WHERE b.barberia_id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$clientes = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

$stmt = $conn->prepare("
    SELECT IFNULL(SUM(precio),0) total
    FROM turnos t
    JOIN barberos b ON t.barbero_id=b.id
    WHERE b.barberia_id=? AND t.estado='completado'
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$ganancia = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

// 🔹 PROMOCIONES
$stmt = $conn->prepare("
    SELECT COUNT(*) total 
    FROM promociones 
    WHERE barbero_id=? AND activo=1
");
$stmt->bind_param("i",$id_barbero);
$stmt->execute();
$promociones_activas = $stmt->get_result()->fetch_assoc()['total'] ?? 0;

// 🔹 TURNOS DEL DÍA
$hoy = date('Y-m-d');
$stmt = $conn->prepare("
    SELECT t.id, t.fecha, t.hora, u.nombre AS cliente, s.nombre AS servicio, t.estado
    FROM turnos t
    JOIN usuarios u ON t.cliente_id=u.id
    JOIN servicios s ON t.servicio_id=s.id
    JOIN barberos b ON t.barbero_id=b.id
    WHERE b.barberia_id=? AND t.fecha=?
    ORDER BY t.hora ASC
");
$stmt->bind_param("is",$barberia_id,$hoy);
$stmt->execute();
$turnos_dia = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// 🔹 GRAFICAS (últimos 7 días)
$labels_ganancias=[];$data_ganancias=[];
for($i=6;$i>=0;$i--){
    $fecha = date('Y-m-d', strtotime("-$i days"));
    $labels_ganancias[] = date('d/m', strtotime($fecha));

    $stmt = $conn->prepare("
        SELECT IFNULL(SUM(precio),0) total
        FROM turnos t
        JOIN barberos b ON t.barbero_id=b.id
        WHERE b.barberia_id=? AND t.fecha=? AND t.estado='completado'
    ");
    $stmt->bind_param("is",$barberia_id,$fecha);
    $stmt->execute();
    $data_ganancias[] = $stmt->get_result()->fetch_assoc()['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UrbanBarber</title>

<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<style>

/* 🔹 RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Inter', 'Segoe UI', sans-serif;
}

/* 🔹 BODY */
body{
    background:#020617;
    color:#e2e8f0;
}

/* 🔹 MAIN */
.main{
    margin-left:260px;
    padding:30px;
    transition:.3s;
}
@media(max-width:768px){
    .main{margin-left:0;}
}

/* 🔹 TITULOS */
h1,h2,h3{
    font-weight:600;
    letter-spacing:-0.5px;
}

/* 🔹 CARDS GRID */
.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
    gap:20px;
    margin-bottom:30px;
}

/* 🔹 CARD PREMIUM */
.card{
    background:#020617;
    border:1px solid #1e293b;
    padding:22px;
    border-radius:16px;
    color:#e2e8f0;
    font-size:1.05em;
    transition:0.25s ease;
    position:relative;
    overflow:hidden;
    cursor:pointer;
}

/* ✨ HOVER PRO */
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 30px rgba(0,0,0,0.6);
    border-color:#334155;
}

/* 🔹 EFECTO BRILLO (ARREGLADO ✅) */
.card::before{
    content:'';
    position:absolute;
    inset:0;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,0.05),transparent);
    opacity:0;
    transition:0.4s;
    pointer-events:none; /* 🔥 FIX CLICK */
}

.card:hover::before{
    opacity:1;
}

/* 🔹 BOTONES */
.btn{
    padding:10px 14px;
    border-radius:10px;
    border:none;
    cursor:pointer;
    font-weight:600;
    transition:0.2s;
}

/* 🔵 */
.btn-primary{
    background:#3b82f6;
    color:white;
}
.btn-primary:hover{
    background:#2563eb;
}

/* 🔴 */
.btn-danger{
    background:#ef4444;
    color:white;
}
.btn-danger:hover{
    background:#dc2626;
}

/* 🔹 TABLAS */
table.dataTable{
    background:#020617 !important;
    border-radius:14px;
    overflow:hidden;
    border:1px solid #1e293b;
}

table.dataTable th{
    background:#020617 !important;
    color:#94a3b8 !important;
    border-bottom:1px solid #1e293b !important;
}

table.dataTable td{
    color:#e2e8f0 !important;
    border-top:1px solid #1e293b !important;
}

/* ❌ SIN VERDE */
table.dataTable tbody tr:hover{
    background:#020617 !important;
}

/* 🔹 SELECT ESTADO */
.estado-turno{
    background:#020617;
    border:1px solid #1e293b;
    color:#e2e8f0;
    padding:6px;
    border-radius:8px;
}

/* 🔹 INPUTS */
input, select{
    background:#020617;
    border:1px solid #1e293b;
    color:#e2e8f0;
    padding:10px;
    border-radius:10px;
}

/* 🔵 FOCUS */
input:focus, select:focus{
    outline:none;
    border-color:#3b82f6;
    box-shadow:0 0 0 1px #3b82f6;
}

/* 🔹 CHART */
.charts{
    margin-top:20px;
    background:#020617;
    border:1px solid #1e293b;
    padding:20px;
    border-radius:16px;
}

/* 🔹 SCROLL */
::-webkit-scrollbar{
    width:8px;
}
::-webkit-scrollbar-thumb{
    background:#1e293b;
    border-radius:10px;
}

/* 🔹 BADGES */
.badge{
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
}

.badge-ok{background:#16a34a;color:white;}
.badge-pend{background:#f59e0b;color:black;}
.badge-cancel{background:#ef4444;color:white;}

</style>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>

<?php include(__DIR__ . '/sidebar.php'); ?>

<div class="main">
<?php if(isset($content)) echo $content; ?>
</div>

</body>
</html>