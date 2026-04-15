<?php

require_once __DIR__ . '/auth_saas.php';

/* 🔥 OBTENER BARBERIA DEL USUARIO */
function getUserBarberiaId(){
    return $_SESSION['barberia_id'] ?? null;
}

/* 🔒 PROTEGER ACCESO POR BARBERIA */
function requireBarberia(){

    requireLogin();

    if (($_SESSION['rol'] ?? '') === 'super_admin') {
        return; // acceso total
    }

    if (!isset($_SESSION['barberia_id'])) {
        echo json_encode([
            'success' => false,
            'message' => 'Barbería no definida'
        ]);
        exit;
    }
}

/* 🔥 VALIDAR ACCESO A UNA BARBERIA */
function validateBarberia($barberia_id){

    if (($_SESSION['rol'] ?? '') === 'super_admin') {
        return true;
    }

    if ($_SESSION['barberia_id'] != $barberia_id) {
        echo json_encode([
            'success' => false,
            'message' => 'Acceso denegado (tenant)'
        ]);
        exit;
    }

    return true;
}