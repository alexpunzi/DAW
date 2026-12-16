<?php

// Funciones que comprueban si existe un usuario identificado u obtienen sus datos.
// La sesión guarda el email del usuario en $_SESSION['usuario'].

require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/url.php';

function usuarioActual(bool $recargar = false): ?array
{
    static $actual = false;

    if ($actual !== false && !$recargar) {
        return $actual;
    }

    $actual = null;
    if (!empty($_SESSION['usuario'])) {
        $actual = buscarUsuario((string)$_SESSION['usuario']);

        if ($actual === null) {
            // El usuario ya no existe entonces se le da de baja 
            unset($_SESSION['usuario'], $_SESSION['id_usuario'], $_SESSION['nombre']);
        } else {
            $_SESSION['id_usuario'] = $actual['id'];
            $_SESSION['nombre']     = $actual['nombre'];
        }
    }

    return $actual;
}

function estaIdentificado(): bool
{
    return usuarioActual() !== null;
}

//Id del usuario identificado (0 si no hay ninguno)
function idUsuarioActual(): int
{
    $usuario = usuarioActual();
    return $usuario !== null ? (int)$usuario['id'] : 0;
}

function requiereUsuario(): array
{
    $usuario = usuarioActual();
    if ($usuario === null) {
        flash_set('error', 'acceso');
        redirigir('index.php');
    }

    return $usuario;
}
