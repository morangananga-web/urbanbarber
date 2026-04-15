<style>

/* RESET BASE */
*{
    box-sizing:border-box;
}

body{
    margin:0;
    padding:0;
    overflow-x:hidden;
}

/* APP WRAPPER */
.app-wrapper{
    display:flex;
    width:100%;
}

/* SIDEBAR ESPACIO RESERVADO */
.sidebar-space{
    width:260px;
    flex-shrink:0;
}

/* CONTENIDO REAL */
.main-content{
    flex:1;
    min-width:0;
    padding:20px;
    background:#0f172a;
    position:relative;
    z-index:1;
}

/* 🔥 BLOQUEO DE ELEMENTOS FLOTANTES */
.card,
.cliente-card,
.cards,
.promo-card,
.chart-box{
    position:relative !important;
    z-index:1 !important;
}

/* TABLE FIX */
table{
    width:100%;
}

/* MOBILE */
@media(max-width:768px){

    .sidebar-space{
        display:none;
    }

    .main-content{
        padding:15px;
    }
}

</style>

<div class="app-wrapper">

    <!-- SIDEBAR -->
    <?php include("sidebar.php"); ?>

    <!-- ESPACIO CONTROLADO -->
    <div class="sidebar-space"></div>

    <!-- CONTENIDO -->
    <div class="main-content">
        <?= $content ?>
    </div>

</div>