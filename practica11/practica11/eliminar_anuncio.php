<?php
require_once __DIR__ . '/includes/bootstrap.php';

$usuario = requiereUsuario();

$id = leerId(get('id'));
$anuncio = ($id !== null) ? anuncioDelUsuario($id, (int)$usuario['id']) : null;

if ($anuncio === null) {
    http_response_code(404);
}

$title = 'Eliminar anuncio';
$esPartePrivada = true;

require_once __DIR__ . "/includes/layout/cabecera.php";
require_once __DIR__ . "/includes/layout/inicio.php";
?>

<section>
    <?php if ($anuncio === null): ?>
        <h2>Anuncio no encontrado</h2>
        <p>El anuncio no existe o no es uno de tus anuncios.</p>
    <?php else: ?>
        <h2>¿Eliminar el anuncio?</h2>

        <section class="alerta-error" role="alert">
            <p>
                Vas a eliminar el anuncio <strong>«<?= e($anuncio['titulo']); ?>»</strong>
                junto con sus <?= count(fotosDeAnuncio($anuncio)); ?> foto(s), sus mensajes y sus
                solicitudes de folleto.
                Esta operación no se puede deshacer.
            </p>
        </section>

        <img src="<?= e(fotoAnuncio($anuncio['foto_principal'])); ?>" alt="<?= e($anuncio['alternativo'] ?: 'Foto principal de ' . $anuncio['titulo']); ?>" width="300" height="200">
        <p><?= e($anuncio['tipo_anuncio']); ?> · <?= e($anuncio['tipo_vivienda']); ?> · <?= euros($anuncio['precio']); ?></p>

        <form action="includes/procesadores/respuesta_eliminar_anuncio.php" method="post">
            <input type="hidden" name="id" value="<?= (int)$anuncio['id']; ?>">
            <button type="submit">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                Sí, eliminar el anuncio
            </button>
            <a href="<?= e(urlPrivada('ver_anuncio.php', ['id' => $anuncio['id']])); ?>">No, volver al anuncio</a>
        </form>
    <?php endif; ?>

    <p><a href="<?= e(urlPrivada('mis_anuncios.php')); ?>">Volver a mis anuncios</a></p>
</section>

<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>