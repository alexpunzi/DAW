<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_anuncio.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('crear_anuncio.php');
}

$resultado = validarAnuncio($_POST, listasAnuncio());

if (!empty($resultado['errores'])) {
    flash_set('anuncio_errores', $resultado['errores']);
    flash_set('anuncio_datos', $resultado['datos']);
    redirigir('crear_anuncio.php');
}

//INSERT del anuncio en la base de datos
$idAnuncio = insertarAnuncio((int)$usuario['id'], $resultado['datos']);

if ($idAnuncio === null) {
    flash_set('anuncio_errores', ['general' => 'No se pudo guardar el anuncio en la base de datos. Inténtalo de nuevo.']);
    flash_set('anuncio_datos', $resultado['datos']);
    redirigir('crear_anuncio.php');
}

//datos del anuncio insertado e invitación a añadir su primera foto
redirigir('anuncio_creado.php', ['id' => $idAnuncio]);
