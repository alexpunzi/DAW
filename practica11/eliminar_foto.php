<?php
require_once __DIR__ . '/includes/bootstrap.php';

$usuario = requiereUsuario();

$idFoto = leerId(get('id'));
$foto = ($idFoto !== null) ? buscarFoto($idFoto) : null;

//solo el dueño del anuncio puede borrar sus fotos
if ($foto !== null && $foto['id_usuario'] !== (int)$usuario['id']) {
    $foto = null;
}

if ($foto === null) {
    http_response_code(404);
}

$title = 'Eliminar foto';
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
        <h2>¿Eliminar la foto?</h2>
        <p>
            Vas a eliminar la foto <strong>«<?= e($foto['titulo']); ?>»</strong>
            del anuncio <strong>«<?= e($foto['titulo_anuncio']); ?>»</strong>. Esta operación
            no se puede deshacer.
        </p>

        <img src="<?= e($foto['ruta']); ?>" alt="<?= e($foto['alternativo']); ?>" width="320" height="220">

        <form action="includes/procesadores/respuesta_eliminar_foto.php" method="post">
            <input type="hidden" name="id" value="<?= (int)$foto['id']; ?>">
            <button type="submit">
                <span class="material-symbols-outlined" aria-hidden="true">delete</span>
                Sí, eliminar la foto
            </button>
            <a href="<?= e(urlPrivada('ver_fotos.php', ['id' => $foto['id_anuncio']])); ?>">No, volver a las fotos</a>
        </form>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>