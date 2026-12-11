<?php
require_once 'includes/bootstrap.php';

$usuario  = requiereUsuario();
$anuncios = anunciosDeUsuario((int)$usuario['id']);

$idsPropios = array_column($anuncios, 'id');

// Si se llega desde un anuncio concreto, el anuncio queda fijado
$idFijo = leerId(get('anuncio'));
if ($idFijo !== null && !in_array($idFijo, $idsPropios, true)) {
    $idFijo = null;
}

$flash        = flash_get_many(['foto_errores', 'foto_datos']);
$errores      = is_array($flash['foto_errores']) ? $flash['foto_errores'] : [];
$datosPrevios = is_array($flash['foto_datos']) ? $flash['foto_datos'] : [];
$idSeleccionado = leerId($datosPrevios['anuncio'] ?? '');

$title          = "Añadir foto a anuncio";
$esPartePrivada = true;

$pintarError = static function (string $campo) use ($errores): void {
    if (!empty($errores[$campo])) {
        echo '<span class="error-text">' . e($errores[$campo]) . '</span>';
    }
};
$claseError = static fn(string $campo): string => !empty($errores[$campo]) ? 'input-error' : '';

require_once "includes/layout/cabecera.php";
require_once "includes/layout/inicio.php";
?>

<section>
    <h2>Añadir foto a un anuncio</h2>

    <?php if (!empty($errores['general'])): ?>
        <section class="alerta-error" role="alert">
            <p><?= e($errores['general']); ?></p>
        </section>
    <?php elseif (!empty($errores)): ?>
        <section class="alerta-error" role="alert">
            <p>Revisa los campos marcados en rojo.</p>
        </section>
    <?php endif; ?>

    <?php if (empty($anuncios)): ?>
        <p>
            No tienes anuncios a los que añadir fotos.
            <a href="<?= e(urlPrivada('crear_anuncio.php')); ?>">Crea un anuncio</a> primero.
        </p>
    <?php else: ?>
        <p><small>* Campos obligatorios</small></p>

        <form action="includes/procesadores/respuesta_anadir_foto.php"
              method="post" enctype="multipart/form-data" novalidate>

            <p>
                <label for="foto">Foto * (JPG, PNG, GIF o WEBP; máximo 5 MB)</label>
                <div class="campo-con-error">
                    <input type="file" id="foto" name="foto" accept="image/*" class="<?= $claseError('foto'); ?>">
                    <?php $pintarError('foto'); ?>
                </div>
            </p>

            <p>
                <label for="alt">Texto alternativo * (mínimo 10 caracteres)</label>
                <div class="campo-con-error">
                    <input type="text" id="alt" name="alt"
                           value="<?= e($datosPrevios['alt'] ?? ''); ?>" class="<?= $claseError('alt'); ?>">
                    <?php $pintarError('alt'); ?>
                </div>
            </p>

            <p>
                <label for="titulo_foto">Título *</label>
                <div class="campo-con-error">
                    <input type="text" id="titulo_foto" name="titulo_foto"
                           value="<?= e($datosPrevios['titulo_foto'] ?? ''); ?>" class="<?= $claseError('titulo_foto'); ?>">
                    <?php $pintarError('titulo_foto'); ?>
                </div>
            </p>

            <p>
                <label for="anuncio">Anuncio *</label>
                <div class="campo-con-error">
                    <?php if ($idFijo !== null): ?>
                        <!-- Anuncio fijo: el select disabled no se envía, por eso va también en un campo oculto -->
                        <select id="anuncio" disabled class="<?= $claseError('anuncio'); ?>">
                            <?php foreach ($anuncios as $a): ?>
                                <option value="<?= (int)$a['id']; ?>" <?= $a['id'] === $idFijo ? 'selected' : ''; ?>>
                                    <?= e($a['titulo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="hidden" name="anuncio" value="<?= (int)$idFijo; ?>">
                        <input type="hidden" name="fijo" value="1">
                    <?php else: ?>
                        <select id="anuncio" name="anuncio" class="<?= $claseError('anuncio'); ?>">
                            <option value="">-- Selecciona un anuncio --</option>
                            <?php foreach ($anuncios as $a): ?>
                                <option value="<?= (int)$a['id']; ?>" <?= $a['id'] === $idSeleccionado ? 'selected' : ''; ?>>
                                    <?= e($a['titulo']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                    <?php $pintarError('anuncio'); ?>
                </div>
            </p>

            <button type="submit">
                <span class="material-symbols-outlined" aria-hidden="true">add_a_photo</span>
                Añadir foto
            </button>
        </form>
    <?php endif; ?>
</section>

<?php
require_once "includes/layout/pie.php";
?>
