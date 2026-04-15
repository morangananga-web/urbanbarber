<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* 🔐 LOGIN */
function requireLogin(){
    if (empty($_SESSION['usuario_id'])) {
        header("Location: /urbanbarber/login.php");
        exit;
    }
}

/* 🔐 ROLES */
function requireRole($roles = []){

    requireLogin();

    $role = $_SESSION['rol'] ?? null;

    if (!$role) {
        header("Location: /urbanbarber/login.php");
        exit;
    }

    // 🔥 FIX CRÍTICO: soportar string o array
    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!in_array($role, $roles)) {
        header("Location: /urbanbarber/login.php");
        exit;
    }
}

/* 🟣 SUPER ADMIN */
function requireSuperAdmin(){
    requireRole(['super_admin']);
}

/* 🟠 OWNER / CHAIN */
function requireOwner(){
    requireRole(['owner','chain_owner','super_admin']);
}

/* 🟢 STAFF */
function requireStaff(){
    requireRole(['staff','owner','chain_owner','super_admin']);
}

/* 🟡 CLIENTE */
function requireCliente(){
    requireRole(['cliente']);
}

/* 🧠 TENANT */
function requireTenant($barberia_id){

    if (($_SESSION['rol'] ?? '') === 'super_admin') return;

    if (!isset($_SESSION['barberia_id'])) {
        header("Location: /urbanbarber/login.php");
        exit;
    }

    if ((int)$_SESSION['barberia_id'] !== (int)$barberia_id) {
        header("Location: /urbanbarber/login.php");
        exit;
    }
}