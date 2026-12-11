<?php
require_once 'includes/bootstrap.php';

$usuario = requiereUsuario(); // parte privada

$enviados  = obtenerMensajesEnviados((int)$usuario['id']);
$recibidos = obtenerMensajesRecibidos((int)$usuario['id']);

$title          = "Mis Mensajes";
$esPartePrivada = true;

// Pinta la lista de mensajes; $enviado indica si se muestra el receptor o el emisor
$pintarMensajes = static function (array $mensajes, bool $enviado): void {
    if (empty($mensajes)) {
        echo '<p>No hay mensajes.</p>';
        return;
    }
    echo '<ul class="cards-grid">';
    foreach ($mensajes as $m) {
        $persona   = $enviado ? $m['destinatario'] : $m['remitente'];
        $idPersona = $enviado ? $m['id_destinatario'] : $m['id_remitente'];
        ?>
        <li class="card">
            <p>
                <strong><?= $enviado ? 'Para (Receptor):' : 'De (Emisor):'; ?></strong>
                <a href="<?= e(urlPrivada('perfil_usuario.php', ['id' => $idPersona])); ?>"><?= e($persona); ?></a>
            </p>
            <p>
                <strong>Anuncio:</strong>
                <a href="<?= e(urlPrivada('anuncio.php', ['id' => $m['id_anuncio']])); ?>"><?= e($m['titulo_anuncio']); ?></a>
            </p>
            <p><strong>Fecha:</strong> <?= e(date('d/m/Y H:i', strtotime($m['fecha']))); ?></p>
            <p><strong>Tipo de mensaje:</strong> <?= e($m['tipo_mensaje']); ?></p>
            <p><strong>Texto:</strong><br><?= nl2br(e($m['texto'])); ?></p>
        </li>
        <?php
    }
    echo '</ul>';
};

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<section>
    <h2>Bandeja de Mensajes</h2>
    <p>Historial de todos los mensajes enviados y recibidos.</p>
</section>

<section>
    <h3>ENVIADOS (<?= count($enviados); ?>)</h3>
    <?php $pintarMensajes($enviados, true); ?>
</section>

<hr>

<section>
    <h3>RECIBIDOS (<?= count($recibidos); ?>)</h3>
    <?php $pintarMensajes($recibidos, false); ?>
</section>

<?php
require_once "includes/layout/pie.php";
?>
