<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_usuario.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('registro.php');
}

// Los datos se conservan temporalmente en sesión, excepto las contraseñas
$datos = [
    'nombre'           => post('nombre'),
    'apellidos'        => post('apellidos'),
    'email'            => post('email'),
    'sexo'             => post('sexo'),
    'fecha_nacimiento' => post('fecha_nacimiento'),
    'ciudad'           => post('ciudad'),
    'pais'             => post('pais'),
];

$errores = validarDatosUsuario($_POST, obtenerMapaPaises());

// El nombre de usuario y el email no pueden estar repetidos
if (empty($errores)) {
    $errorDuplicado = existeUsuarioOEmail($datos['nombre'], $datos['email']);
    if ($errorDuplicado !== null) {
        $campo = str_contains($errorDuplicado, 'correo') ? 'email' : 'nombre';
        $errores[$campo] = $errorDuplicado;
    }
}

// Foto de perfil (opcional): se guarda solo si el resto de datos es correcto
$foto = null;
if (empty($errores) && hayFicheroSubido('foto')) {
    $subida = guardarImagenSubida('foto', 'perfil');
    if (isset($subida['error'])) {
        $errores['foto'] = $subida['error'];
    } else {
        $foto = $subida['ruta'];
    }
}

if (!empty($errores)) {
    flash_set('registro_errores', $errores);
    flash_set('registro_datos', $datos);
    redirigir('registro.php');
}

// La fecha se guarda en la BD con el formato AAAA-MM-DD
$datos['fecha_nacimiento'] = normalizarFecha($datos['fecha_nacimiento']);

// INSERT del usuario en la base de datos
$datosInsercion = $datos;
$datosInsercion['password'] = $_POST['password'];
$datosInsercion['foto']     = $foto;

$nuevoId = registrarUsuario($datosInsercion);

if ($nuevoId === null) {
    borrarImagenSubida($foto);
    flash_set('registro_error_general', 'No se pudo completar el registro en la base de datos.');
    flash_set('registro_datos', $datos);
    redirigir('registro.php');
}

$datos['foto'] = $foto;   // null si no subió ninguna

flash_set('registro_datos', $datos);
flash_set('registro_exito', true);
redirigir('registro.php');