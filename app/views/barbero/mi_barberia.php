<?php
require_once __DIR__ . '/../../../includes/conexion.php';
require_once __DIR__ . '/../../../includes/auth_saas.php';

/* 🔐 SOLO OWNER */
requireRole(['owner','chain_owner','super_admin']);

$usuario_id = (int) $_SESSION['usuario_id'];
$barberia_id = $_SESSION['barberia_id'] ?? 0;

if(!$barberia_id){
    die("❌ No hay barbería asignada");
}

/* 🔥 DATOS BARBERÍA */
$stmt = $conn->prepare("
    SELECT * FROM barberias WHERE id=?
");
$stmt->bind_param("i",$barberia_id);
$stmt->execute();
$b = $stmt->get_result()->fetch_assoc();

ob_start();
?>

<h2>🏪 Mi Barbería</h2>

<div class="grid">

    <!-- 🔹 FORM -->
    <div class="card form-card">

        <h3>⚙️ Configuración</h3>

        <form action="guardar_barberia.php" method="POST" enctype="multipart/form-data">

            <div class="form-group">
                <label>Nombre</label>
                <input name="nombre" value="<?= htmlspecialchars($b['nombre']) ?>" required>
            </div>

            <div class="form-group">
                <label>Dirección</label>
                <input name="direccion" value="<?= htmlspecialchars($b['direccion']) ?>">
            </div>

            <div class="form-group">
                <label>Teléfono</label>
                <input name="telefono" value="<?= htmlspecialchars($b['telefono']) ?>">
            </div>

            <div class="form-group">
                <label>Slug (link público)</label>
                <input name="slug" value="<?= htmlspecialchars($b['slug']) ?>">
            </div>

            <div class="form-group">
                <label>Logo</label>
                <input type="file" name="logo">
            </div>

            <div class="form-group">
                <label>Banner</label>
                <input type="file" name="banner">
            </div>

            <button class="btn">💾 Guardar cambios</button>

        </form>

    </div>

    <!-- 🔹 PREVIEW -->
    <div class="card preview">

        <h3>👁️ Vista previa</h3>

        <?php if(!empty($b['logo'])): ?>
            <img src="/urbanbarber/uploads/<?= $b['logo'] ?>" class="logo">
        <?php else: ?>
            <div class="logo placeholder">💈</div>
        <?php endif; ?>

        <h2><?= htmlspecialchars($b['nombre']) ?></h2>

        <p class="info">
            📍 <?= htmlspecialchars($b['direccion'] ?? 'Sin dirección') ?><br>
            📞 <?= htmlspecialchars($b['telefono'] ?? 'Sin teléfono') ?>
        </p>

        <div class="link-box">
            🔗 Link público:
            <br>
            <b>http://localhost/urbanbarber/b/<?= $b['slug'] ?></b>
        </div>

        <a href="/urbanbarber/b/<?= $b['slug'] ?>" target="_blank" class="btn-secondary">
            🌐 Ver página
        </a>

    </div>

</div>

<style>
.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

@media(max-width:768px){
.grid{grid-template-columns:1fr;}
}

/* CARDS */
.card{
background:#1e293b;
padding:20px;
border-radius:14px;
color:white;
}

/* FORM */
.form-group{
display:flex;
flex-direction:column;
margin-bottom:12px;
}

label{
font-size:13px;
color:#94a3b8;
margin-bottom:4px;
}

input{
padding:10px;
border-radius:8px;
border:none;
background:#0f172a;
color:white;
}

/* BOTONES */
.btn{
background:#22c55e;
color:black;
padding:12px;
border:none;
border-radius:10px;
cursor:pointer;
font-weight:bold;
margin-top:10px;
}

.btn-secondary{
display:block;
margin-top:15px;
text-align:center;
background:#3b82f6;
padding:10px;
border-radius:10px;
color:white;
text-decoration:none;
}

/* PREVIEW */
.preview{
text-align:center;
}

.logo{
width:100px;
height:100px;
border-radius:14px;
object-fit:cover;
margin-bottom:10px;
}

.placeholder{
display:flex;
align-items:center;
justify-content:center;
background:#334155;
font-size:30px;
}

.info{
color:#94a3b8;
margin-top:10px;
}

.link-box{
margin-top:15px;
background:#0f172a;
padding:10px;
border-radius:10px;
font-size:13px;
word-break:break-all;
}
</style>

<?php
$content = ob_get_clean();
include(__DIR__ . "/layout/layout.php");
?>