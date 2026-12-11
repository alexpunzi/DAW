<?php

//campos del formulario de anuncio (crear y modificar)
const CAMPOS_ANUNCIO = [
    'tipo_anuncio', 'tipo_vivienda', 'titulo', 'descripcion', 'precio', 'ciudad', 'pais',
    'superficie', 'habitaciones', 'banos', 'planta', 'ano_construccion',
];

// Valida el formulario de anuncio con las listas de la BD (tipos y países).
function validarAnuncio(array $entrada, array $listas): array
{
    $datos = [];
    foreach (CAMPOS_ANUNCIO as $nombre) {
        $datos[$nombre] = isset($entrada[$nombre]) && is_scalar($entrada[$nombre])
            ? trim((string)$entrada[$nombre])
            : '';
    }
    //se admite la coma como separador decimal
    $datos['precio']     = str_replace(',', '.', $datos['precio']);
    $datos['superficie'] = str_replace(',', '.', $datos['superficie']);

    $errores = [];

    if ($datos['tipo_anuncio'] === '') {
        $errores['tipo_anuncio'] = 'Debes seleccionar el tipo de anuncio.';
    } elseif (!ctype_digit($datos['tipo_anuncio']) || !isset($listas['tipos_anuncio'][(int)$datos['tipo_anuncio']])) {
        $errores['tipo_anuncio'] = 'El tipo de anuncio seleccionado no es válido.';
    }

    if ($datos['tipo_vivienda'] === '') {
        $errores['tipo_vivienda'] = 'Debes seleccionar el tipo de vivienda.';
    } elseif (!ctype_digit($datos['tipo_vivienda']) || !isset($listas['tipos_vivienda'][(int)$datos['tipo_vivienda']])) {
        $errores['tipo_vivienda'] = 'El tipo de vivienda seleccionado no es válido.';
    }

    if ($datos['titulo'] === '') {
        $errores['titulo'] = 'El título del anuncio es obligatorio.';
    } elseif (mb_strlen($datos['titulo']) < 5) {
        $errores['titulo'] = 'El título debe tener al menos 5 caracteres.';
    } elseif (mb_strlen($datos['titulo']) > 150) {
        $errores['titulo'] = 'El título no puede tener más de 150 caracteres.';
    }

    if ($datos['descripcion'] === '') {
        $errores['descripcion'] = 'La descripción es obligatoria.';
    } elseif (mb_strlen($datos['descripcion']) < 10) {
        $errores['descripcion'] = 'La descripción debe tener al menos 10 caracteres.';
    } elseif (mb_strlen($datos['descripcion']) > 4000) {
        $errores['descripcion'] = 'La descripción no puede tener más de 4000 caracteres.';
    }

    if ($datos['precio'] === '') {
        $errores['precio'] = 'El precio es obligatorio.';
    } elseif (!is_numeric($datos['precio']) || (float)$datos['precio'] <= 0) {
        $errores['precio'] = 'El precio debe ser un número mayor que cero.';
    } elseif ((float)$datos['precio'] > 99999999.99) {
        $errores['precio'] = 'El precio es demasiado alto.';
    }

    if ($datos['ciudad'] === '') {
        $errores['ciudad'] = 'La ciudad es obligatoria.';
    } elseif (mb_strlen($datos['ciudad']) > 100) {
        $errores['ciudad'] = 'La ciudad no puede tener más de 100 caracteres.';
    }

    if ($datos['pais'] === '') {
        $errores['pais'] = 'El país es obligatorio.';
    } elseif (!ctype_digit($datos['pais']) || !isset($listas['paises'][(int)$datos['pais']])) {
        $errores['pais'] = 'El país seleccionado no es válido.';
    }

    if ($datos['superficie'] !== '' && (!is_numeric($datos['superficie']) || (float)$datos['superficie'] <= 0)) {
        $errores['superficie'] = 'La superficie debe ser un número positivo.';
    }

    if ($datos['habitaciones'] !== '' && (!ctype_digit($datos['habitaciones']) || (int)$datos['habitaciones'] > 999)) {
        $errores['habitaciones'] = 'El número de habitaciones debe ser un número entero no negativo.';
    }

    if ($datos['banos'] !== '' && (!ctype_digit($datos['banos']) || (int)$datos['banos'] > 999)) {
        $errores['banos'] = 'El número de baños debe ser un número entero no negativo.';
    }

    if ($datos['planta'] !== '' && !preg_match('/^-?\d{1,3}$/', $datos['planta'])) {
        $errores['planta'] = 'La planta debe ser un número entero (negativo para sótanos).';
    }

    $anyoActual = (int)date('Y');
    if ($datos['ano_construccion'] !== ''
        && (!ctype_digit($datos['ano_construccion'])
            || (int)$datos['ano_construccion'] < 1800
            || (int)$datos['ano_construccion'] > $anyoActual + 5)) {
        $errores['ano_construccion'] = 'El año de construcción debe estar entre 1800 y ' . ($anyoActual + 5) . '.';
    }

    return ['errores' => $errores, 'datos' => $datos];
}
