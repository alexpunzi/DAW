<?php
require_once 'includes/bootstrap.php';

// Control de acceso: solo usuarios identificados
$usuarioActual = requiereUsuario();

$misDatosFlash = flash_get_many(['mis_datos_errores', 'mis_datos_form', 'mis_datos_exito']);
$exito         = $misDatosFlash['mis_datos_exito'] === true;
$errores       = is_array($misDatosFlash['mis_datos_errores']) ? $misDatosFlash['mis_datos_errores'] : [];

// Si venimos de un envío con errores mostramos lo enviado; si no, los datos de la BD
$datosPrevios = is_array($misDatosFlash['mis_datos_form'])
    ? $misDatosFlash['mis_datos_form'] + ['foto' => $usuarioActual['foto']]
    : [
        'nombre'           => $usuarioActual['nombre'],
        'email'            => $usuarioActual['email'],
        'sexo'             => $usuarioActual['sexo'],
        'fecha_nacimiento' => $usuarioActual['fnacimiento'],
        'ciudad'           => $usuarioActual['ciudad'],
        'pais'             => $usuarioActual['pais'],
        'foto'             => $usuarioActual['foto'],
    ];

$paises     = obtenerPaises();
$modo       = 'edicion';
$actionForm = 'includes/procesadores/respuesta_mis_datos.php';

$title          = "Mis datos";
$esPartePrivada = true;
$scriptsExtra   = scriptsValidacion([
    'js/utilidades.js',
    'js/validadores.js',
    'js/registro.js'
]);

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<h2>Mis datos</h2>

<?php if ($exito): ?>
    <?php
    $nombresPaises = obtenerMapaPaises();
    $sexos = ['1' => 'Hombre', '2' => 'Mujer'];
    ?>
    <section class="alerta-exito" role="status">
        <p><strong>Modificación realizada.</strong> Tus datos son:</p>
        
        <figure>
            <img src="<?= e(fotoPerfil($usuarioActual['foto'])); ?>"
                alt="Tu foto de perfil"
                width="120"
                height="120">
            <figcaption>Tu foto de perfil actual.</figcaption>
        </figure>
        
        <ul>
            <li><strong>Nombre de usuario:</strong> <?= e($usuarioActual['nombre']); ?></li>
            <li><strong>Email:</strong> <?= e($usuarioActual['email']); ?></li>
            <li><strong>Sexo:</strong> <?= e($sexos[(string)$usuarioActual['sexo']] ?? 'No especificado'); ?></li>
            <li><strong>Fecha de nacimiento:</strong> <?= !empty($usuarioActual['fnacimiento']) ? e(date('d/m/Y', strtotime($usuarioActual['fnacimiento']))) : ''; ?></li>
            <li><strong>Ciudad:</strong> <?= e($usuarioActual['ciudad'] ?? ''); ?></li>
            <li><strong>País:</strong> <?= e($nombresPaises[(int)$usuarioActual['pais']] ?? ''); ?></li>
            <li><strong>Contraseña:</strong> por seguridad no se muestra.</li>
        </ul>
    </section>
<?php endif; ?>

<p><small>* Campos obligatorios</small></p>

<?php require 'includes/vistas/form_usuario.php'; ?>

<section>
    <h3>Darme de baja</h3>
    <p>
        Si ya no quieres usar PI - Pisos &amp; Inmuebles puedes eliminar tu cuenta y todos tus datos.
        <a href="<?= e(urlPrivada('darme_baja.php')); ?>">
            <span class="material-symbols-outlined" aria-hidden="true">person_remove</span>
            Darme de baja
        </a>
    </p>
</section>

<?php require_once "includes/layout/pie.php"; ?>
