<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Respuesta de "Añadir foto a anuncio": muestra la foto insertada
$usuario = requiereUsuario();
$idFoto  = leerId(get('id'));
$foto    = ($idFoto !== null) ? buscarFoto($idFoto) : null;

// Solo el dueño del anuncio puede ver esta confirmación
if ($foto !== null && $foto['id_usuario'] !== (int)$usuario['id']) {
    $foto = null;
}

if ($foto === null) {
    http_response_code(404);
}

$title          = 'Foto añadida';
$esPartePrivada = true;

require_once __DIR__ . "/includes/layout/cabecera.php";
require_once __DIR__ . "/includes/layout/inicio.php";
?>

<section>
    <?php if ($foto === null): ?>
        <h2>Foto no encontrada</h2>
        <p>La foto no existe o no pertenece a uno de tus anuncios.</p>
        <p><a href="<?= e(urlPrivada('mis_anuncios.php')); ?>">Volver a mis anuncios</a></p>
    <?php else: ?>
        <h2>Foto añadida</h2>

        <section class="alerta-exito" role="status">
            <p><strong>Inserción realizada.</strong> La nueva foto es:</p>
        </section>

        <ul>
            <li><strong>Título:</strong> <?= e($foto['titulo']); ?></li>
            <li><strong>Texto alternativo:</strong> <?= e($foto['alternativo']); ?></li>
            <li><strong>Anuncio:</strong> <?= e($foto['titulo_anuncio']); ?></li>
            <li><strong>Fichero:</strong> <?= e($foto['ruta']); ?></li>
        </ul>

        <figure>
            <img src="<?= e($foto['ruta']); ?>" alt="<?= e($foto['alternativo']); ?>" width="320" height="220">
            <figcaption><?= e($foto['titulo']); ?></figcaption>
        </figure>

        <p>
            <a href="<?= e(urlPrivada('anadir_foto.php', ['anuncio' => $foto['id_anuncio']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">add_a_photo</span>
                Añadir otra foto
            </a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('ver_anuncio.php', ['id' => $foto['id_anuncio']])); ?>">Ver el anuncio</a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('ver_fotos.php', ['id' => $foto['id_anuncio']])); ?>">Ver todas sus fotos</a>
        </p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>
