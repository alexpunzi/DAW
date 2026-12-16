<?php
require_once 'includes/bootstrap.php';

// Exigir usuario identificado
$usuario = requiereUsuario();

// Se muestra el mensaje guardado en la BD (solo si lo ha enviado el usuario actual)
$idMensaje = leerId(get('id'));
$mensaje   = ($idMensaje !== null) ? buscarMensaje($idMensaje) : null;
if ($mensaje !== null && $mensaje['id_remitente'] !== (int)$usuario['id']) {
    $mensaje = null;
}

if ($mensaje === null) {
    http_response_code(404);
}

$title          = "Mensaje Enviado";
$esPartePrivada = true;

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<?php if ($mensaje === null): ?>
    <section>
        <h2>Mensaje no encontrado</h2>
        <p>El mensaje no existe o no lo has enviado tú.</p>
        <p><a href="<?= e(urlPrivada('mis_mensajes.php')); ?>">Ir a mis mensajes</a></p>
    </section>
<?php else: ?>
    <section>
        <h2>Mensaje enviado con éxito</h2>

        <p>
            <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
            Tu mensaje se ha enviado correctamente al anunciante.
        </p>
    </section>

    <section>
        <h3>Resumen de tu envío</h3>

        <ul>
            <li>
                <strong>Anuncio:</strong>
                <a href="<?= e(urlPrivada('anuncio.php', ['id' => $mensaje['id_anuncio']])); ?>"><?= e($mensaje['titulo_anuncio']); ?></a>
            </li>
            <li><strong>Para:</strong> <?= e($mensaje['destinatario']); ?></li>
            <li><strong>Tipo de mensaje:</strong> <?= e($mensaje['tipo_mensaje']); ?></li>
            <li><strong>Fecha:</strong> <?= e(date('d/m/Y H:i', strtotime($mensaje['fecha']))); ?></li>
            <li><strong>Texto:</strong><br><?= nl2br(e($mensaje['texto'])); ?></li>
        </ul>

        <p>
            <a href="<?= e(urlPrivada('mis_mensajes.php')); ?>">Ver todos mis mensajes</a>
            &nbsp;|&nbsp;
            <a href="<?= e(urlPrivada('anuncio.php', ['id' => $mensaje['id_anuncio']])); ?>">Volver al anuncio</a>
        </p>
    </section>
<?php endif; ?>

<?php
require_once "includes/layout/pie.php";
?>
