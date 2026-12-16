<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_mensaje.php';


$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('index_sesion.php');
}

$tipoMensaje  = post('tipo_mensaje');
$textoMensaje = post('texto_mensaje');
$idAnuncio    = leerId(post('id_anuncio'));
$anuncio      = ($idAnuncio !== null) ? buscarAnuncio($idAnuncio) : null;

if ($anuncio === null) {
    flash_set('aviso', 'El anuncio al que intentas enviar el mensaje no existe.');
    redirigir('index_sesion.php');
}

//ecorrecion de la practica anterior que era medio raro
// el propietario no puede enviarse mensajes a sí mismo
if (esPropietario($anuncio, (int)$usuario['id'])) {
    flash_set('aviso', 'No puedes enviarte mensajes a ti mismo: este anuncio es tuyo.');
    redirigir('ver_anuncio.php', ['id' => $anuncio['id']]);
}

$errores = validarMensaje($tipoMensaje, $textoMensaje, obtenerTiposMensaje());
$datos   = ['tipo_mensaje' => $tipoMensaje, 'texto_mensaje' => $textoMensaje];

if (!empty($errores)) {
    flash_set('mensaje_errores', $errores);
    flash_set('mensaje_datos', $datos);
    redirigir('mensaje.php', ['id' => $anuncio['id']]);
}

// NSERT del mensaje,el destinatario es el dueño del anuncio
$idMensaje = insertarMensaje(
    (int)$tipoMensaje,
    $textoMensaje,
    (int)$anuncio['id'],
    (int)$usuario['id'],
    (int)$anuncio['id_usuario']
);

if ($idMensaje === null) {
    flash_set('mensaje_errores', ['general' => 'No se pudo enviar el mensaje. Inténtalo de nuevo.']);
    flash_set('mensaje_datos', $datos);
    redirigir('mensaje.php', ['id' => $anuncio['id']]);
}

// Página de confirmación con los datos guardados
redirigir('mensaje_enviado.php', ['id' => $idMensaje]);
