<?php
// aca iniciamos sesion o si ya lo estaba 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// aca se genera o recupera un token csrf quue se almacenaba en la sesion
function generarTokenCSRF() {
    // Si no existe un token en sesión, lo crea con 32 bytes aleatorios
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// aca se verifica que el token enviado en el form sea valido mediante un booleano
function verificarTokenCSRF($token) {
    if (!isset($_SESSION['csrf_token']) || $token !== $_SESSION['csrf_token']) {
        return false;
    }
    // (Opcional) Regenerar token después de usarlo para mayor seguridad
    // unset($_SESSION['csrf_token']);
    return true;
}