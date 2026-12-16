<?php

require_once __DIR__ . '/../repositorios/carga_usuarios.php';
require_once __DIR__ . '/../lib/session.php';
require_once __DIR__ . '/../lib/recordar.php';

function autenticarUsuario(string $email, string $password): array
{
    $email = trim($email);

    if ($email === '' || $password === '') {
        return [
            'error' => 'vacio',
            'usuario' => null,
            'ultima_sesion' => null,
            'error_historial' => false,
        ];
    }

    $usuario = buscarUsuario($email);
    if ($usuario === null) {
        return [
            'error' => 'credenciales',
            'usuario' => null,
            'ultima_sesion' => null,
            'error_historial' => false,
        ];
    }

    // Comprobamos contraseña (admite hash con password_hash o texto plano de pruebas)
    if (!verificarClave($usuario, $password)) {
        return [
            'error' => 'credenciales',
            'usuario' => null,
            'ultima_sesion' => null,
            'error_historial' => false,
        ];
    }

    // Si la contraseña estaba guardada en texto plano (datos de prueba), se cifra ahora
    if (password_get_info((string)$usuario['password'])['algo'] === null) {
        actualizarClave((int)$usuario['id'], $password);
    }

    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $usuario['id'];
    $_SESSION['usuario']    = $usuario['email'];
    $_SESSION['nombre']     = $usuario['nombre'];
    $_SESSION['id_estilo']  = $usuario['id_estilo'];
    if (isset($usuario['estilo'])) {
        $_SESSION['estilo'] = $usuario['estilo'];
    }

    $ultimaSesion = null;
    $errorHistorial = false;
    try {
        $ultimaSesion = registrarUltimaSesion($usuario['email']);
    } catch (RuntimeException $error) {
        error_log($error->getMessage());
        $errorHistorial = true;
    }

    return [
        'error' => null,
        'usuario' => $usuario,
        'ultima_sesion' => $ultimaSesion,
        'error_historial' => $errorHistorial,
    ];
}

function crearTokenRecordatorio(string $email): string
{
    $token = bin2hex(random_bytes(32));
    registrarTokenEnServidor($email, $token);

    return $token;
}

function cerrarSesionActual(): bool
{
    $recordatorioRevocado = true;
    if (isset($_COOKIE['recordarme']) && is_string($_COOKIE['recordarme'])) {
        try {
            eliminarTokenRecordarme($_COOKIE['recordarme']);
        } catch (RuntimeException $error) {
            error_log($error->getMessage());
            $recordatorioRevocado = false;
        }
    }

    $errorCierre = $recordatorioRevocado
        ? null
        : ($_SESSION['flash']['error'] ?? null);
    $_SESSION = [];
    if ($errorCierre !== null) {
        flash_set('error', $errorCierre);
    }
    session_regenerate_id(true);

    borrarCookiesApp();

    return $recordatorioRevocado;
}