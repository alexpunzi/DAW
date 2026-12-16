<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_anuncio.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis_anuncios.php');
}

//el anuncio debe existir y ser del usuario
$id = leerId(post('id'));
if ($id === null || !usuarioEsPropietarioDeAnuncio($id, (int)$usuario['id'])) {
    flash_set('aviso', 'El anuncio que intentas modificar no existe o no es tuyo.');
    redirigir('mis_anuncios.php');
}

$resultado = validarAnuncio($_POST, listasAnuncio());

if (!empty($resultado['errores'])) {
    flash_set('anuncio_errores', $resultado['errores']);
    flash_set('anuncio_datos', $resultado['datos']);
    redirigir('modificar_anuncio.php', ['id' => $id]);
}

//UPDATE del anuncio (el WHERE incluye el usuario)
if (!actualizarAnuncio($id, (int)$usuario['id'], $resultado['datos'])) {
    flash_set('anuncio_errores', ['general' => 'No se pudieron guardar los cambios en la base de datos.']);
    flash_set('anuncio_datos', $resultado['datos']);
    redirigir('modificar_anuncio.php', ['id' => $id]);
}

//ficha del anuncio con los datos ya modificados
flash_set('exito', 'Modificación realizada. Tu anuncio ha quedado así:');
redirigir('ver_anuncio.php', ['id' => $id]);
