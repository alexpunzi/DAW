<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/validaciones/valida_anuncio.php';

$usuario = requiereUsuario();
$id      = leerId(get('id'));
$anuncio = ($id !== null) ? anuncioDelUsuario($id, (int)$usuario['id']) : null;

if ($anuncio === null) {
    http_response_code(404);
}

$flash   = flash_get_many(['anuncio_errores', 'anuncio_datos']);
$errores = is_array($flash['anuncio_errores']) ? $flash['anuncio_errores'] : [];

// Datos que se muestran: los enviados (si hubo errores) o los actuales de la BD
if (is_array($flash['anuncio_datos'])) {
    $datosPrevios = $flash['anuncio_datos'];
} elseif ($anuncio !== null) {
    $car = $anuncio['caracteristicas'];
    $datosPrevios = [
        'tipo_anuncio'     => (string)$anuncio['id_tanuncio'],
        'tipo_vivienda'    => (string)$anuncio['id_tvivienda'],
        'titulo'           => $anuncio['titulo'],
        'descripcion'      => (string)$anuncio['descripcion'],
        'precio'           => rtrim(rtrim(number_format($anuncio['precio'], 2, '.', ''), '0'), '.'),
        'ciudad'           => (string)$anuncio['ciudad'],
        'pais'             => $anuncio['id_pais'] > 0 ? (string)$anuncio['id_pais'] : '',
        'superficie'       => $car['superficie'] > 0 ? (string)$car['superficie'] : '',
        'habitaciones'     => (string)$car['habitaciones'],
        'banos'            => (string)$car['banos'],
        'planta'           => (string)$car['planta'],
        'ano_construccion' => $car['ano_construccion'] > 0 ? (string)$car['ano_construccion'] : '',
    ];
} else {
    $datosPrevios = [];
}

$listas         = listasAnuncio();
$title          = $anuncio ? 'Modificar anuncio - ' . $anuncio['titulo'] : 'Anuncio no encontrado';
$esPartePrivada = true;

require_once __DIR__ . "/includes/layout/cabecera.php";
require_once __DIR__ . "/includes/layout/inicio.php";
?>

<section>
    <?php if ($anuncio === null): ?>
        <h2>Anuncio no encontrado</h2>
        <p>El anuncio no existe o no es uno de tus anuncios.</p>
        <p><a href="<?= e(urlPrivada('mis_anuncios.php')); ?>">Volver a mis anuncios</a></p>
    <?php else: ?>
        <h2>Modificar anuncio</h2>
        <?php
        $actionForm = 'includes/procesadores/respuesta_modificar_anuncio.php';
        $idAnuncio  = $anuncio['id'];
        $textoBoton = 'Guardar cambios';
        require __DIR__ . '/includes/vistas/form_anuncio.php';
        ?>
        <p><a href="<?= e(urlPrivada('ver_anuncio.php', ['id' => $anuncio['id']])); ?>">Cancelar y volver al anuncio</a></p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>
