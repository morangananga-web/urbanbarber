<?php session_start(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UrbanBarber</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    height:100vh;
    background: radial-gradient(circle at top, #1a1a1a, #000);
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    text-align:center;
}

/* CONTENEDOR */
.container{
    width:100%;
    max-width:400px;
    padding:20px;
}

/* LOGO */
.logo{
    width:140px;
    margin-bottom:30px;
    transition: transform .3s;
}

.logo:hover{
    transform: scale(1.05);
}

/* TITULO */
.title{
    font-size:36px;
    letter-spacing:4px;
    color:#d4af37;
    margin-bottom:40px;
    font-weight:bold;
}

/* BOTONES */
.btn{
    width:100%;
    padding:16px;
    margin-bottom:15px;
    border-radius:30px;
    font-size:16px;
    letter-spacing:2px;
    cursor:pointer;
    transition:.3s;
    font-weight:bold;
    text-transform: uppercase;
}

/* BOTON BORDE */
.btn-outline{
    background:transparent;
    border:2px solid #d4af37;
    color:#d4af37;
}

.btn-outline:hover{
    background:#d4af37;
    color:black;
}

/* BOTON SOLIDO */
.btn-solid{
    background:#d4af37;
    border:none;
    color:black;
}

.btn-solid:hover{
    opacity:.85;
}

/* LINK LOGIN */
.link{
    margin-top:10px;
    display:block;
    color:#aaa;
    font-size:14px;
    text-decoration:none;
}

.link:hover{
    color:#d4af37;
}

/* MOBILE */
@media(max-width:500px){
    body{
        padding:20px;
    }
    .title{
        font-size:28px;
    }
    .btn{
        font-size:14px;
        padding:14px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- LOGO -->
    <img src="public/logo.png" class="logo" alt="UrbanBarber Logo">

    <!-- TITULO -->
    <div class="title">URBANBARBER</div>

    <!-- BOTONES -->
    <button class="btn btn-outline" onclick="window.location.href='app/views/cliente/dashboard.php'">
        AGENDAR TURNO
    </button>

    <button class="btn btn-solid" onclick="window.location.href='registro.php'">
        Crear cuenta
    </button>

    <!-- LINK LOGIN -->
    <a href="login.php" class="link">¿Ya tenés cuenta? Iniciar sesión</a>

</div>

</body>
</html>