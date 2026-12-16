<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Respuesta de "Crear anuncio": muestra el anuncio insertado e invita a añadir su primera foto
$usuario = requiereUsuario();
$id      = leerId(get('id'));
$anuncio = ($id !== null) ? anuncioDelUsuario($id, (int)$usuario['id']) : null;

if ($anuncio === null) {
    http_response_code(404);
}

$title          = $anuncio ? 'Anuncio creado - ' . $anuncio['titulo'] : 'Anuncio no encontrado';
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
        <?php $car = $anuncio['caracteristicas']; ?>
        <h2>Anuncio creado</h2>

        <section class="alerta-exito" role="status">
            <p><strong>Inserción realizada.</strong> El nuevo anuncio es:</p>
        </section>

        <ul>
            <li><strong>Título:</strong> <?= e($anuncio['titulo']); ?></li>
            <li><strong>Texto:</strong> <?= nl2br(e($anuncio['descripcion'])); ?></li>
            <li><strong>Tipo de anuncio:</strong> <?= e($anuncio['tipo_anuncio']); ?></li>
            <li><strong>Tipo de vivienda:</strong> <?= e($anuncio['tipo_vivienda']); ?></li>
            <li><strong>Precio:</strong> <?= euros($anuncio['precio']); ?></li>
            <li><strong>Ciudad:</strong> <?= e($anuncio['ciudad']); ?></li>
            <li><strong>País:</strong> <?= e($anuncio['pais']); ?></li>
            <?php if ($car['superficie'] > 0): ?>
                <li><strong>Superficie:</strong> <?= (int)$car['superficie']; ?> m²</li>
            <?php endif; ?>
            <li><strong>Habitaciones:</strong> <?= (int)$car['habitaciones']; ?></li>
            <li><strong>Baños:</strong> <?= (int)$car['banos']; ?></li>
            <?php if ($car['planta'] !== ''): ?>
                <li><strong>Planta:</strong> <?= e($car['planta']); ?></li>
            <?php endif; ?>
            <?php if ($car['ano_construccion'] > 0): ?>
                <li><strong>Año de construcción:</strong> <?= (int)$car['ano_construccion']; ?></li>
            <?php endif; ?>
        </ul>

        <section class="conBorde">
            <h3>Añade la primera foto de tu anuncio</h3>
            <p>Tu anuncio todavía no tiene fotos. La primera foto que añadas será su foto principal.</p>
            <p>
                <a href="<?= e(urlPrivada('anadir_foto.php', ['anuncio' => $anuncio['id']])); ?>">
                    <span class="material-symbols-outlined" aria-hidden="true">add_a_photo</span>
                    Añadir la primera foto
                </a>
                &nbsp;|&nbsp;
                <a href="<?= e(urlPrivada('ver_anuncio.php', ['id' => $anuncio['id']])); ?>">Ver el anuncio</a>
            </p>
        </section>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>
