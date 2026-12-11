<?php
// Subida de imágenes de anuncios y de fotos de perfil 

const FOTO_PERFIL_DEFECTO  = 'img/default.png';
const FOTO_ANUNCIO_DEFECTO = 'img/sin-foto.png';
const DIR_SUBIDAS          = 'img/subidas';
const TAM_MAX_FOTO         = 5 * 1024 * 1024; // 5 MB

//ruta de la foto de un anuncio o la imagen por defecto si no tiene
function fotoAnuncio($ruta): string
{
    return (is_string($ruta) && trim($ruta) !== '') ? $ruta : FOTO_ANUNCIO_DEFECTO;
}

//ruta de la foto de perfil o la imagen por defecto si no tiene
function fotoPerfil($ruta): string
{
    return (is_string($ruta) && trim($ruta) !== '') ? $ruta : FOTO_PERFIL_DEFECTO;
}

//indica si en el formulario se ha elegido un fichero en el campo $campo
function hayFicheroSubido(string $campo): bool
{
    return isset($_FILES[$campo]['error']) && $_FILES[$campo]['error'] !== UPLOAD_ERR_NO_FILE;
}

// Valida y guarda la imagen subida en el campo $campo.
// Devuelve ['ruta' => 'img/subidas/...'] o ['error' => 'mensaje'].
function guardarImagenSubida(string $campo, string $prefijo): array
{
    if (!isset($_FILES[$campo]) || !is_array($_FILES[$campo]) || is_array($_FILES[$campo]['error'])) {
        return ['error' => 'La foto es obligatoria.'];
    }

    $fichero = $_FILES[$campo];

    switch ($fichero['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            return ['error' => 'La foto es obligatoria.'];
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            return ['error' => 'La foto es demasiado grande.'];
        default:
            return ['error' => 'No se pudo recibir la foto. Inténtalo de nuevo.'];
    }

    if ($fichero['size'] <= 0 || $fichero['size'] > TAM_MAX_FOTO) {
        return ['error' => 'La foto debe ocupar como máximo 5 MB.'];
    }

    //se comprueba que realmente es una imagen 
    $info = @getimagesize($fichero['tmp_name']);
    $extensiones = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
    ];
    if ($info === false || !isset($extensiones[$info[2]])) {
        return ['error' => 'La foto debe ser una imagen JPG, PNG, GIF o WEBP.'];
    }

    $dirAbsoluto = __DIR__ . '/../../' . DIR_SUBIDAS;
    if (!is_dir($dirAbsoluto) && !mkdir($dirAbsoluto, 0775, true) && !is_dir($dirAbsoluto)) {
        return ['error' => 'No se pudo crear la carpeta de fotos en el servidor.'];
    }

    // Nombre único para no sobrescribir otras fotos
    $nombre = preg_replace('/[^a-z0-9_-]/i', '', $prefijo) . '_' . bin2hex(random_bytes(8))
        . '.' . $extensiones[$info[2]];

    if (!move_uploaded_file($fichero['tmp_name'], $dirAbsoluto . '/' . $nombre)) {
        return ['error' => 'No se pudo guardar la foto en el servidor.'];
    }

    return ['ruta' => DIR_SUBIDAS . '/' . $nombre];
}

//borra del disco un fichero subido por la aplicación 
function borrarImagenSubida(?string $ruta): void
{
    if ($ruta === null || !str_starts_with($ruta, DIR_SUBIDAS . '/')) {
        return;
    }
    $nombre = basename($ruta);
    $absoluta = __DIR__ . '/../../' . DIR_SUBIDAS . '/' . $nombre;
    if (is_file($absoluta)) {
        @unlink($absoluta);
    }
}
