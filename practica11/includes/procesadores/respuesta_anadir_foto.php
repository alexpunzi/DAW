<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_foto.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('anadir_foto.php');
}

$datos = [
    'anuncio'     => post('anuncio'),
    'alt'         => post('alt'),
    'titulo_foto' => post('titulo_foto'),
];
$fijo = post('fijo') === '1'; // el anuncio venía bloqueado en el formulario

//si el fichero supera post_max_size PHP vacía $_POST y $_FILES
if (empty($_POST) && empty($_FILES) && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
    flash_set('foto_errores', ['foto' => 'La foto es demasiado grande.']);
    redirigir('anadir_foto.php');
}

$errores = validarFoto($datos);

//verificamos que el anuncio pertenezca al usuario
if (!isset($errores['anuncio']) && !usuarioEsPropietarioDeAnuncio((int)$datos['anuncio'], (int)$usuario['id'])) {
    $errores['anuncio'] = 'El anuncio seleccionado no es válido.';
}

//el fichero se guarda solo si el resto de datos es correcto
$ruta = null;
if (empty($errores)) {
    $subida = guardarImagenSubida('foto', 'anuncio' . (int)$datos['anuncio']);
    if (isset($subida['error'])) {
        $errores['foto'] = $subida['error'];
    } else {
        $ruta = $subida['ruta'];
    }
} elseif (!hayFicheroSubido('foto')) {
    $errores['foto'] = 'La foto es obligatoria.';
}

$volver = static function (array $errores) use ($datos, $fijo): void {
    flash_set('foto_errores', $errores);
    flash_set('foto_datos', $datos);
    redirigir('anadir_foto.php', $fijo ? ['anuncio' => $datos['anuncio']] : []);
};

if (!empty($errores)) {
    $volver($errores);
}

// INSERT de la foto (si el anuncio no tenía foto principal, esta pasa a serlo)
$idFoto = insertarFoto((int)$datos['anuncio'], $datos['titulo_foto'], $ruta, $datos['alt']);
if ($idFoto === null) {
    borrarImagenSubida($ruta);
    $volver(['general' => 'No se pudo guardar la foto en la base de datos. Inténtalo de nuevo.']);
}

//la respuesta sera en la pagina con los datos de la nueva foto añadida 
redirigir('foto_anadida.php', ['id' => $idFoto]);
