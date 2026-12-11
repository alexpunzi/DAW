<?php
require_once __DIR__ . '/../bootstrap.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('darme_baja.php');
}

$password = isset($_POST['password_actual']) && is_string($_POST['password_actual'])
    ? $_POST['password_actual']
    : '';

if ($password === '') {
    flash_set('baja_error', 'Debes escribir tu contraseña actual para confirmar la baja.');
    redirigir('darme_baja.php');
}
if (!verificarClave($usuario, $password)) {
    flash_set('baja_error', 'La contraseña no es correcta.');
    redirigir('darme_baja.php');
}

//rutas de las fotos subidas por el usuario 

// DELETE del usuario y de todos sus datos (transacción)
if (!eliminarUsuario((int)$usuario['id'])) {
    flash_set('baja_error', 'No se pudo completar la baja. Inténtalo de nuevo.');
    redirigir('darme_baja.php');
}

foreach ($fotosSubidas as $ruta) {
    borrarImagenSubida($ruta);
}

//se revoca el "Recordarme", se borran las cookies de la aplicación y se cierra la sesión
actualizarEmailEnRegistros($usuario['email'], null);
borrarCookiesApp();
$_SESSION = [];
session_regenerate_id(true);

//respuesta "Borrado realizado", lo mostramoos en la pagina principal
flash_set('exito', 'Borrado realizado: tu cuenta y todos tus datos se han eliminado. ¡Hasta pronto, '
    . $usuario['nombre'] . '!');
redirigir('index.php');
