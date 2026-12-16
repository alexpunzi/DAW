<?php

//comprueba una dirección de email con las reglas del enunciado (simplificación del estándar):
//parte-local@dominio, parte-local de 1 a 64 caracteres, dominio de 1 a 255, total como máximo 254.
//se combinan comprobaciones programadas  y expresiones regulares.
function emailValido(string $email): bool
{
    if ($email === '' || strlen($email) > 254 || substr_count($email, '@') !== 1) {
        return false;
    }

    [$local, $dominio] = explode('@', $email);

    //parte local: letras inglesas, dígitos, los caracteres !#$%&'*+-/=?^_`{|}~ y el punto
    // (el punto no puede ir al principio, ni al final, ni dos o más seguidos)
    if (strlen($local) < 1 || strlen($local) > 64) {
        return false;
    }
    $car = "[a-zA-Z0-9!#$%&'*+\\/=?^_`{|}~-]";
    if (!preg_match('/^' . $car . '+(\\.' . $car . '+)*$/', $local)) {
        return false;
    }

    // Dominio: uno o más subdominios separados por punto; cada subdominio de 1 a 63 caracteres
    // con letras inglesas, dígitos y guion (el guion no puede ir ni al principio ni al final)
    if (strlen($dominio) < 1 || strlen($dominio) > 255) {
        return false;
    }
    foreach (explode('.', $dominio) as $subdominio) {
        if (strlen($subdominio) < 1 || strlen($subdominio) > 63) {
            return false;
        }
        if (!preg_match('/^[a-zA-Z0-9]([a-zA-Z0-9-]*[a-zA-Z0-9])?$/', $subdominio)) {
            return false;
        }
    }

    return true;
}

//convierte una fecha escrita como AAAA-MM-DD o DD/MM/AAAA al formato AAAA-MM-DD.
//devuelve null si no es una fecha válida (por ejemplo 31/02/2000).
function normalizarFecha(string $texto): ?string
{
    $texto = trim($texto);
    if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})$/', $texto, $m)) {
        [$anyo, $mes, $dia] = [(int)$m[1], (int)$m[2], (int)$m[3]];
    } elseif (preg_match('#^(\d{1,2})/(\d{1,2})/(\d{4})$#', $texto, $m)) {
        [$dia, $mes, $anyo] = [(int)$m[1], (int)$m[2], (int)$m[3]];
    } else {
        return null;
    }

    if (!checkdate($mes, $dia, $anyo)) {
        return null;
    }

    return sprintf('%04d-%02d-%02d', $anyo, $mes, $dia);
}

// Valida el formulario de usuario (registro y "Mis datos").// $paises: países de la BD (id => nombre). En edición la contraseña nueva es opcional.
function validarDatosUsuario(array $datos, array $paises, bool $esEdicion = false): array
{
    $campo = static function (string $nombre) use ($datos): string {
        return isset($datos[$nombre]) && is_scalar($datos[$nombre]) ? trim((string)$datos[$nombre]) : '';
    };
    $errores = [];

    $nombre = $campo('nombre');
    if ($nombre === '') {
        $errores['nombre'] = 'El nombre de usuario es obligatorio.';
    } elseif (!preg_match('/^[a-zA-Z][a-zA-Z0-9]{2,14}$/', $nombre)) {
        $errores['nombre'] = 'El nombre debe tener entre 3 y 15 letras inglesas o números y no puede empezar por un número.';
    }

    if (!$esEdicion) {
        $apellidos = $campo('apellidos');
        if ($apellidos === '') {
            $errores['apellidos'] = 'Debes escribir al menos un apellido.';
        } elseif (!preg_match('/^[\p{L}]+([ \-\'][\p{L}]+)*$/u', $apellidos)) {
            $errores['apellidos'] = 'Los apellidos solo pueden tener letras, espacios y guiones.';
        }
    }

    $pass1 = isset($datos['password']) && is_string($datos['password']) ? $datos['password'] : '';
    $pass2 = isset($datos['confirmar_password']) && is_string($datos['confirmar_password']) ? $datos['confirmar_password'] : '';
    if (!$esEdicion || $pass1 !== '' || $pass2 !== '') {
        if ($pass1 === '') {
            $errores['password'] = 'La contraseña es obligatoria.';
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d_-]{6,15}$/', $pass1)) {
            $errores['password'] = 'La contraseña debe tener de 6 a 15 caracteres (letras inglesas, números, - y _) con al menos una mayúscula, una minúscula y un número.';
        }

        if ($pass2 === '') {
            $errores['confirmar_password'] = 'Debes repetir la contraseña.';
        } elseif ($pass1 !== $pass2) {
            $errores['confirmar_password'] = 'Las contraseñas introducidas no coinciden.';
        }
    }

    // Email
    $email = $campo('email');
    if ($email === '') {
        $errores['email'] = 'El correo electrónico es obligatorio.';
    } elseif (!emailValido($email)) {
        $errores['email'] = 'Introduce un correo electrónico válido (formato parte-local@dominio, ej.: ana.lopez@ua.es).';
    }

    // Sexo
    if (!in_array($campo('sexo'), ['1', '2'], true)) {
        $errores['sexo'] = 'Selecciona una opción válida.';
    }

    // Fecha de nacimiento: obligatoria, válida y con 18 años cumplidos el día del registro
    $fnacTexto = $campo('fecha_nacimiento');
    $fnac = normalizarFecha($fnacTexto);
    if ($fnacTexto === '') {
        $errores['fecha_nacimiento'] = 'La fecha de nacimiento es obligatoria.';
    } elseif ($fnac === null || (int)substr($fnac, 0, 4) < 1900) {
        $errores['fecha_nacimiento'] = 'La fecha de nacimiento no es válida (usa el formato DD/MM/AAAA).';
    } else {
        // Fecha en la que se cumplen 18 años; el mismo día del cumpleaños ya está permitido
        $mayoriaEdad = (new DateTime($fnac))->modify('+18 years')->format('Y-m-d');
        if ($mayoriaEdad > date('Y-m-d')) {
            $errores['fecha_nacimiento'] = 'Debes tener al menos 18 años.';
        }
    }

    // Ciudad (opcional)
    if (mb_strlen($campo('ciudad')) > 100) {
        $errores['ciudad'] = 'La ciudad no puede tener más de 100 caracteres.';
    }

    // País (opcional, pero si se elige debe existir en la BD)
    $pais = $campo('pais');
    if ($pais !== '' && (!ctype_digit($pais) || !isset($paises[(int)$pais]))) {
        $errores['pais'] = 'El país seleccionado no es válido.';
    }

    return $errores;
}
