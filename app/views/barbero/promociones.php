<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

requireRole(['owner','chain_owner','super_admin']);

$barberia_id = $_SESSION['barberia_id'] ?? 0;
$owner_id = $_SESSION['usuario_id'];

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* =========================
   ➕ CREAR PROMOCIÓN
========================= */
if(isset($_POST['crear'])){

    $tipo = $_POST['tipo'];
    $visitas = (int)$_POST['visitas'];
    $valor = (int)$_POST['valor'];

    $stmt = $conn->prepare("
        INSERT INTO promociones
        (owner_id, barberia_id, activo, tipo, visitas_necesarias, valor)
        VALUES (?, ?, 1, ?, ?, ?)
    ");

    $stmt->bind_param("iisii", $owner_id, $barberia_id, $tipo, $visitas, $valor);
    $stmt->execute();

    header("Location: promociones.php?ok=1");
    exit;
}

/* =========================
   ⏯ TOGGLE
========================= */
if(isset($_GET['toggle'])){

    $id = (int)$_GET['toggle'];

    $stmt = $conn->prepare("
        UPDATE promociones
        SET activo = IF(activo=1,0,1)
        WHERE id = ?
        AND owner_id = ?
        AND barberia_id = ?
    ");

    $stmt->bind_param("iii", $id, $owner_id, $barberia_id);
    $stmt->execute();

    header("Location: promociones.php?ok=toggle");
    exit;
}

/* =========================
   ❌ DELETE
========================= */
if(isset($_GET['delete'])){

    $id = (int)$_GET['delete'];

    $stmt = $conn->prepare("
        DELETE FROM promociones
        WHERE id = ?
        AND owner_id = ?
        AND barberia_id = ?
    ");

    $stmt->bind_param("iii", $id, $owner_id, $barberia_id);
    $stmt->execute();

    header("Location: promociones.php?ok=delete");
    exit;
}

/* =========================
   📦 LISTADO
========================= */
$stmt = $conn->prepare("
    SELECT *
    FROM promociones
    WHERE barberia_id = ?
    ORDER BY activo DESC, id DESC
");

$stmt->bind_param("i", $barberia_id);
$stmt->execute();
$promos = $stmt->get_result();

ob_start();
?>

<h2>🎁 Promociones</h2>

<div class="top-bar">
    <p class="subtitle">Gestioná las promociones de tu barbería</p>
</div>

<?php if(isset($_GET['ok'])): ?>
<div class="empty">
    ✅ Acción realizada correctamente
</div>
<?php endif; ?>

<!-- =========================
     CREAR PROMO
========================= -->
<div class="clientes-grid">

<div class="cliente-card" style="flex-direction:column;align-items:stretch;gap:10px;">

    <form method="POST" class="form">

        <div class="row">
            <select name="tipo">
                <option value="descuento">💸 Descuento</option>
                <option value="gratis">🎁 Gratis</option>
            </select>

            <input type="number" name="visitas" placeholder="Visitas necesarias">
            <input type="number" name="valor" placeholder="Valor">
        </div>

        <button class="btn-save" name="crear">➕ Crear promoción</button>

    </form>

</div>

</div>

<br>

<!-- =========================
     LISTADO PROMOS
========================= -->
<div class="clientes-grid">

<?php while($p = $promos->fetch_assoc()): ?>

<div class="cliente-card">

    <div class="left">

        <div class="avatar" style="background:#22c55e;">
            🎁
        </div>

        <div class="info">

            <div class="nombre">
                <?= htmlspecialchars($p['tipo']) ?>
            </div>

            <div class="email">
                Visitas: <?= $p['visitas_necesarias'] ?>
            </div>

            <div class="stats">
                💰 Valor: $<?= $p['valor'] ?>
            </div>

        </div>

    </div>

    <div class="right">

        <div class="badge <?= $p['activo'] ? 'top' : '' ?>"
             style="<?= $p['activo'] ? 'background:#22c55e;color:black;' : 'background:#ef4444;color:white;' ?>">
            <?= $p['activo'] ? 'ACTIVA' : 'PAUSADA' ?>
        </div>

        <div style="display:flex;gap:5px;margin-top:10px;">

            <a href="?toggle=<?= $p['id'] ?>">
                <button class="small-btn">⏯</button>
            </a>

            <a href="?delete=<?= $p['id'] ?>">
                <button class="small-btn danger">❌</button>
            </a>

        </div>

    </div>

</div>

<?php endwhile; ?>

</div>

<style>

/* reutiliza estilo clientes.php */

.top-bar{margin-bottom:20px;}

.subtitle{
color:#94a3b8;
font-size:14px;
}

/* GRID */
.clientes-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
gap:15px;
}

/* CARD */
.cliente-card{
background:#1e293b;
border-radius:16px;
padding:15px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 5px 20px rgba(0,0,0,0.4);
}

/* LEFT */
.left{
display:flex;
gap:12px;
align-items:center;
}

.avatar{
width:45px;
height:45px;
border-radius:50%;
display:flex;
align-items:center;
justify-content:center;
font-weight:bold;
font-size:18px;
background:#22c55e;
}

.info{
display:flex;
flex-direction:column;
gap:3px;
}

.nombre{font-weight:bold;}
.email{font-size:12px;color:#94a3b8;}
.stats{font-size:13px;color:#cbd5f5;}

/* RIGHT */
.right{
display:flex;
flex-direction:column;
align-items:flex-end;
gap:5px;
}

.badge{
padding:5px 8px;
border-radius:8px;
font-size:12px;
}

.small-btn{
padding:6px 8px;
border:none;
border-radius:6px;
background:#334155;
color:white;
cursor:pointer;
}

.small-btn.danger{
background:#ef4444;
}

/* FORM */
.form{
display:flex;
flex-direction:column;
gap:10px;
}

.row{
display:flex;
gap:10px;
flex-wrap:wrap;
}

input,select{
flex:1;
padding:10px;
border-radius:10px;
border:none;
background:#0f172a;
color:white;
}

.btn-save{
background:#22c55e;
color:black;
padding:10px;
border:none;
border-radius:10px;
cursor:pointer;
font-weight:bold;
}

</style>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>