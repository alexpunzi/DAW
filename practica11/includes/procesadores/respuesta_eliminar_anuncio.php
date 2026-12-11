<?php
require_once __DIR__ . '/../bootstrap.php';

$usuario = requiereUsuario(); 

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    redirigir('mis_anuncios.php'); 
}

$id = leerId(post('id')); 
$anuncio = ($id !== null) ? anuncioDelUsuario($id, (int)$usuario['id']) : null;

if ($anuncio === null || !eliminarAnuncio($id, (int)$usuario['id'])) {
    flash_set('aviso', 'No se pudo eliminar el anuncio (no existe o no es tuyo).');
    redirigir('mis_anuncios.php');
}

//se borran también del disco las fotos que se subieron para este anuncio
foreach (fotosDeAnuncio($anuncio) as $foto) {
    borrarImagenSubida($foto['ruta']);
}

flash_set('exito', 'Borrado realizado: se ha eliminado el anuncio «' . $anuncio['titulo'] . '».');
redirigir('mis_anuncios.php');