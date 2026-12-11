<?php
require_once 'includes/bootstrap.php';
require_once 'includes/validaciones/valida_anuncio.php';

requiereUsuario();

//si hubo errores al enviar, se recuperan los datos y los mensajes
$flash        = flash_get_many(['anuncio_errores', 'anuncio_datos']);
$errores      = is_array($flash['anuncio_errores']) ? $flash['anuncio_errores'] : [];
$datosPrevios = is_array($flash['anuncio_datos']) ? $flash['anuncio_datos'] : [];

$listas = listasAnuncio();

$title          = "Crear anuncio";
$esPartePrivada = true;

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<section>
    <h2>Crear anuncio</h2>

    <p>
        Rellena los datos del anuncio. Después de guardarlo podrás añadirle fotos
        (la primera foto que añadas será la foto principal).
    </p>

    <?php
    $actionForm = 'includes/procesadores/respuesta_crear_anuncio.php';
    $idAnuncio  = null;
    $textoBoton = 'Crear anuncio';
    require __DIR__ . '/includes/vistas/form_anuncio.php';
    ?>
</section>

<?php
require_once "includes/layout/pie.php";
?>
