<?php
require_once __DIR__ . '/../bootstrap.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis_anuncios.php');
}

$idFoto = leerId(post('id'));
$foto   = ($idFoto !== null) ? buscarFoto($idFoto) : null;

if ($foto === null || !eliminarFoto($idFoto, (int)$usuario['id'])) {
    flash_set('aviso', 'No se pudo eliminar la foto (no existe o no es tuya).');
    redirigir('mis_anuncios.php');
}

borrarImagenSubida($foto['ruta']);

flash_set('exito', 'Borrado realizado: se ha eliminado la foto «' . $foto['titulo'] . '».');
redirigir('ver_fotos.php', ['id' => $foto['id_anuncio']]);