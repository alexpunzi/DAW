<?php
require_once 'includes/bootstrap.php';

// Exigir usuario identificado para enviar mensajes
$usuario = requiereUsuario();

$idAnuncio = leerId(get('id')) ?? leerId(get('id_anuncio'));
$anuncio   = ($idAnuncio !== null) ? buscarAnuncio($idAnuncio) : null;

// No tiene sentido enviarse un mensaje a uno mismo: el propietario va a la ficha de su anuncio
if ($anuncio !== null && esPropietario($anuncio, (int)$usuario['id'])) {
    flash_set('aviso', 'No puedes enviarte mensajes a ti mismo: este anuncio es tuyo.');
    redirigir('ver_anuncio.php', ['id' => $anuncio['id']]);
}

if ($anuncio === null) {
    http_response_code(404);
}

$tiposMensaje = obtenerTiposMensaje();

$flash        = flash_get_many(['mensaje_errores', 'mensaje_datos']);
$errores      = is_array($flash['mensaje_errores']) ? $flash['mensaje_errores'] : [];
$datosPrevios = is_array($flash['mensaje_datos']) ? $flash['mensaje_datos'] : [];

$title          = "Enviar Mensaje";
$esPartePrivada = true;

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<section>
    <?php if ($anuncio === null): ?>
        <h2>Anuncio no encontrado</h2>
        <p>El anuncio al que quieres enviar un mensaje no existe o el identificador no es válido.</p>
        <p><a href="<?= e(urlInicio()); ?>">Volver a la página de inicio</a></p>
    <?php else: ?>
        <h2>Contactar con el anunciante</h2>

        <p>
            Anuncio:
            <a href="<?= e(urlPrivada('anuncio.php', ['id' => $anuncio['id']])); ?>"><?= e($anuncio['titulo']); ?></a>
            · Anunciante: <strong><?= e($anuncio['usuario']); ?></strong>
        </p>

        <?php if (!empty($errores['general'])): ?>
            <section class="alerta-error" role="alert">
                <p><?= e($errores['general']); ?></p>
            </section>
        <?php endif; ?>

        <p><small>* Campos obligatorios</small></p>

        <form action="includes/procesadores/respuesta_mensaje.php" method="post" novalidate>

            <!-- Campo oculto para mantener la referencia del anuncio sobre el que se consulta -->
            <input type="hidden" name="id_anuncio" value="<?= (int)$anuncio['id']; ?>">

            <p>
                <label for="tipo_mensaje">Tipo de mensaje *</label>
                <div class="campo-con-error">
                    <select id="tipo_mensaje" name="tipo_mensaje"
                            class="<?= !empty($errores['tipo_mensaje']) ? 'input-error' : ''; ?>">
                        <option value="">Selecciona el motivo...</option>
                        <?php foreach ($tiposMensaje as $idTipo => $nombreTipo): ?>
                            <option value="<?= (int)$idTipo; ?>"
                                <?= (string)($datosPrevios['tipo_mensaje'] ?? '') === (string)$idTipo ? 'selected' : ''; ?>>
                                <?= e($nombreTipo); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errores['tipo_mensaje'])): ?>
                        <span class="error-text"><?= e($errores['tipo_mensaje']); ?></span>
                    <?php endif; ?>
                </div>
            </p>

            <p>
                <label for="texto_mensaje">Texto del mensaje *</label>
                <div class="campo-con-error">
                    <textarea id="texto_mensaje" name="texto_mensaje" rows="6" cols="50"
                              placeholder="Escribe tu mensaje aquí..."
                              class="<?= !empty($errores['texto_mensaje']) ? 'input-error' : ''; ?>"><?= e($datosPrevios['texto_mensaje'] ?? ''); ?></textarea>
                    <?php if (!empty($errores['texto_mensaje'])): ?>
                        <span class="error-text"><?= e($errores['texto_mensaje']); ?></span>
                    <?php endif; ?>
                </div>
            </p>

            <button type="submit">
                <span class="material-symbols-outlined" aria-hidden="true">send</span>
                Enviar mensaje
            </button>
        </form>
    <?php endif; ?>
</section>

<?php
require_once "includes/layout/pie.php";
?>
