<?php

//valida el formulario de envío de mensajes a un anunciante.
//$tiposPermitidos: tipos de mensaje de la BD (id => nombre). Devuelve [campo => mensaje].
function validarMensaje(string $tipoMensaje, string $textoMensaje, array $tiposPermitidos): array
{
    $errores = [];

    if ($tipoMensaje === '') {
        $errores['tipo_mensaje'] = 'Debes seleccionar el tipo de mensaje.';
    } elseif (!ctype_digit($tipoMensaje) || !isset($tiposPermitidos[(int)$tipoMensaje])) {
        $errores['tipo_mensaje'] = 'El tipo de mensaje seleccionado no es válido.';
    }

    if (trim($textoMensaje) === '') {
        $errores['texto_mensaje'] = 'El texto del mensaje no puede estar vacío ni contener solo espacios.';
    } elseif (mb_strlen($textoMensaje) > 4000) {
        $errores['texto_mensaje'] = 'El texto del mensaje no puede tener más de 4000 caracteres.';
    }

    return $errores;
}
