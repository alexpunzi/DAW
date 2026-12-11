<?php
require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../validaciones/valida_usuario.php';

$usuario = requiereUsuario();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir('mis_datos.php');
}

//conservamos los datos del formulario en sesión (excepto las contraseñas)
$datos = [
    'nombre'           => post('nombre'),
    'email'            => post('email'),
    'sexo'             => post('sexo'),
    'fecha_nacimiento' => post('fecha_nacimiento'),
    'ciudad'           => post('ciudad'),
    'pais'             => post('pais'),
];

$errores = validarDatosUsuario($_POST, obtenerMapaPaises(), true);

//para guardar cualquier cambio hay que confirmar con la contraseña actual
$passwordActual = isset($_POST['password_actual']) && is_string($_POST['password_actual']) ? $_POST['password_actual'] : '';
if ($passwordActual === '') {
    $errores['password_actual'] = 'Escribe tu contraseña actual para confirmar los cambios.';
} elseif (!verificarClave($usuario, $passwordActual)) {
    $errores['password_actual'] = 'La contraseña actual no es correcta.';
}

//el nombre de usuario y el email no pueden coincidir con los de otro usuario
if (empty($errores)) {
    $errorDuplicado = existeUsuarioOEmail($datos['nombre'], $datos['email'], (int)$usuario['id']);
    if ($errorDuplicado !== null) {
        $campo = str_contains($errorDuplicado, 'correo') ? 'email' : 'nombre';
        $errores[$campo] = $errorDuplicado;
    }
}

//nueva foto de perfil (opcional) o quitar la actual
$nuevaFoto = null;
if (empty($errores)) {
    if (hayFicheroSubido('foto')) {
        $subida = guardarImagenSubida('foto', 'perfil');
        if (isset($subida['error'])) {
            $errores['foto'] = $subida['error'];
        } else {
            $nuevaFoto = $subida['ruta'];
        }
    } elseif (post('quitar_foto') === '1') {
        $nuevaFoto = FOTO_PERFIL_DEFECTO;
    }
}

if (!empty($errores)) {
    flash_set('mis_datos_errores', $errores);
    flash_set('mis_datos_form', $datos);
    redirigir('mis_datos.php');
}

//la fecha se guarda en la BD con el formato AAAA-MM-DD
$datos['fecha_nacimiento'] = normalizarFecha($datos['fecha_nacimiento']);

$nuevaClave = isset($_POST['password']) && is_string($_POST['password']) && $_POST['password'] !== ''
    ? $_POST['password']
    : null;

//UPDATE de los datos del usuario
if (!actualizarUsuario((int)$usuario['id'], $datos, $nuevaClave, $nuevaFoto)) {
    if ($nuevaFoto !== null) {
        borrarImagenSubida($nuevaFoto);
    }
    flash_set('mis_datos_errores', ['general' => 'No se pudieron guardar los cambios en la base de datos.']);
    flash_set('mis_datos_form', $datos);
    redirigir('mis_datos.php');
}

//si se cambió la foto, se borra la anterior del disco (solo si era una foto subida)
if ($nuevaFoto !== null && $usuario['foto'] !== $nuevaFoto) {
    borrarImagenSubida($usuario['foto']);
}

//el email identifica al usuario en la sesión y en los ficheros de "recordarme"
if ($datos['email'] !== $usuario['email']) {
    actualizarEmailEnRegistros($usuario['email'], $datos['email']);
    $_SESSION['usuario'] = $datos['email'];
}
$_SESSION['nombre'] = $datos['nombre'];

flash_set('mis_datos_exito', true);
redirigir('mis_datos.php');
