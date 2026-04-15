<?php
if (!defined('BASE_PATH')) {
    define('BASE_PATH', realpath(__DIR__ . '/../../..'));
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>UrbanBarber App</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

/* 🔥 RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:system-ui, -apple-system, sans-serif;
}

/* 🔥 BODY */
body{
    background:#0f172a;
    color:white;
}

/* 🔥 CONTENT */
.content{
    padding:20px;
    padding-bottom:90px; /* espacio para bottom nav */
    min-height:100vh;
}

/* 🔥 BOTTOM NAV */
.bottom-nav{
    position:fixed;
    bottom:0;
    left:0;
    width:100%;
    height:70px;
    background:rgba(2,6,23,0.85);
    backdrop-filter:blur(10px);
    display:flex;
    justify-content:space-around;
    align-items:center;
    border-top:1px solid rgba(255,255,255,0.05);
    z-index:999;
}

/* 🔥 ITEM */
.nav-item{
    text-decoration:none;
    color:#94a3b8;
    font-size:12px;
    display:flex;
    flex-direction:column;
    align-items:center;
    transition:.3s;
}

/* ICON */
.nav-item span{
    font-size:22px;
    margin-bottom:2px;
    transition:.3s;
}

/* ACTIVE */
.nav-item.active{
    color:#22c55e;
}

.nav-item.active span{
    transform:translateY(-3px) scale(1.2);
}

/* HOVER */
.nav-item:active span{
    transform:scale(0.9);
}

/* 🔥 ANIMACIONES */
.fade-in{
    animation:fade .5s ease;
}

@keyframes fade{
    from{opacity:0;transform:translateY(10px);}
    to{opacity:1;transform:translateY(0);}
}

</style>
</head>

<body>
