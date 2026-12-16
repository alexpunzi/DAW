<?php
require_once __DIR__ . '/includes/bootstrap.php';

$usuario = requiereUsuario();

$id      = leerId(get('id'));
// Solo se puede ver desde aquí un anuncio propio (comparamos por Id de usuario de la BD)
$anuncio = ($id !== null) ? anuncioDelUsuario($id, (int)$usuario['id']) : null;

if ($anuncio === null) {
    http_response_code(404);
}

$title          = $anuncio ? "Ver anuncio - " . $anuncio['titulo'] : "Anuncio no encontrado";
$esPartePrivada = true;

require_once __DIR__ . "/includes/layout/cabecera.php";
require_once __DIR__ . "/includes/layout/inicio.php";
?>

<?php if ($anuncio === null): ?>
    <section>
        <h2>Anuncio no encontrado</h2>
        <p>El anuncio no existe o no es uno de tus anuncios.</p>
        <p><a href="<?= e(urlPrivada('mis_anuncios.php')); ?>">Volver a mis anuncios</a></p>
    </section>
<?php else: ?>
    <?php
    $idAnuncio = $id;
    require __DIR__ . "/includes/layout/ficha_anuncio.php";
    ?>

    <section class="conBorde">
        <h3>Gestionar este anuncio</h3>
        <p>
            <a href="<?= e(urlPrivada('modificar_anuncio.php', ['id' => $anuncio['id']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">edit</span>
                Modificar anuncio
            </a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('anadir_foto.php', ['anuncio' => $anuncio['id']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">add_a_photo</span>
                Añadir una foto
            </a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('ver_fotos.php', ['id' => $anuncio['id']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">photo_library</span>
                Ver / eliminar fotos
            </a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('mensaje_anuncio.php', ['id' => $anuncio['id']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">mail</span>
                Ver mensajes
            </a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('eliminar_anuncio.php', ['id' => $anuncio['id']])); ?>">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                Eliminar anuncio
            </a>
        </p>
    </section>

    <p><a href="<?= e(urlPrivada('mis_anuncios.php')); ?>">Volver a mis anuncios</a></p>
<?php endif; ?>

<?php
require_once __DIR__ . "/includes/layout/pie.php";
?>
