<?php

// Valida los datos de texto del formulario de añadir una foto a un anuncio.
// Recibe el array con los datos enviados ($_POST) y devuelve [campo => mensaje].
// El fichero de la foto se valida al guardarlo (guardarImagenSubida()).
function validarFoto(array $datos): array
{
    $errores = [];

    $idAnuncio = trim((string)($datos['anuncio'] ?? ''));
    $textoAlt  = trim((string)($datos['alt'] ?? ''));
    $titulo    = trim((string)($datos['titulo_foto'] ?? ''));

    if ($idAnuncio === '' || !ctype_digit($idAnuncio) || (int)$idAnuncio <= 0) {
        $errores['anuncio'] = 'Debes seleccionar un anuncio válido.';
    }

    //el texto alternativo es obligatorio y debe tener al menos 10 caracteres
    if ($textoAlt === '') {
        $errores['alt'] = 'El texto alternativo es obligatorio.';
    } elseif (mb_strlen($textoAlt) < 10) {
        $errores['alt'] = 'El texto alternativo debe tener una longitud mínima de 10 caracteres.';
    } elseif (mb_strlen($textoAlt) > 255) {
        $errores['alt'] = 'El texto alternativo no puede tener más de 255 caracteres.';
    } elseif (preg_match('/^(foto|fotograf[ií]a|imagen|texto|picture|image)(\s|$|[.,:;-])/iu', $textoAlt)) {
        $errores['alt'] = 'El texto alternativo no puede empezar por un texto redundante como "foto", "imagen" o "texto": describe lo que se ve.';
    }

    if ($titulo === '') {
        $errores['titulo_foto'] = 'El título de la foto es obligatorio.';
    } elseif (mb_strlen($titulo) > 150) {
        $errores['titulo_foto'] = 'El título de la foto no puede tener más de 150 caracteres.';
    }

    return $errores;
}
