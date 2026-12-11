<?php
//formulario de anuncio compartido por crear_anuncio.php y modificar_anuncio.php.

$datosPrevios = $datosPrevios ?? [];
$errores      = $errores ?? [];
$idAnuncio    = $idAnuncio ?? null;

$valor = static fn(string $campo): string => (string)($datosPrevios[$campo] ?? '');

//pinta el mensaje de error de un campo 
$pintarError = static function (string $campo) use ($errores): void {
    if (!empty($errores[$campo])) {
        echo '<span class="error-text">' . e($errores[$campo]) . '</span>';
    }
};
$claseError = static fn(string $campo): string => !empty($errores[$campo]) ? 'input-error' : '';

//campos opcionales de características: nombre => etiqueta
$camposCaracteristicas = [
    'superficie'       => 'Superficie (m²)',
    'habitaciones'     => 'Número de habitaciones',
    'banos'            => 'Número de baños',
    'planta'           => 'Planta',
    'ano_construccion' => 'Año de construcción',
];
?>

<?php if (!empty($errores['general'])): ?>
    <section class="alerta-error" role="alert">
        <p><?= e($errores['general']); ?></p>
    </section>
<?php elseif (!empty($errores)): ?>
    <section class="alerta-error" role="alert">
        <p>Revisa los campos marcados en rojo.</p>
    </section>
<?php endif; ?>

<p><small>* Campos obligatorios</small></p>

<form action="<?= e($actionForm); ?>" method="post" novalidate>

    <?php if ($idAnuncio !== null): ?>
        <input type="hidden" name="id" value="<?= (int)$idAnuncio; ?>">
    <?php endif; ?>

    <p>
        <label for="tipo_anuncio">Tipo de anuncio *</label>
        <div class="campo-con-error">
            <select id="tipo_anuncio" name="tipo_anuncio" class="<?= $claseError('tipo_anuncio'); ?>">
                <option value="">Selecciona un tipo de anuncio...</option>
                <?php foreach ($listas['tipos_anuncio'] as $idTipo => $nombreTipo): ?>
                    <option value="<?= (int)$idTipo; ?>" <?= $valor('tipo_anuncio') === (string)$idTipo ? 'selected' : ''; ?>>
                        <?= e($nombreTipo); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $pintarError('tipo_anuncio'); ?>
        </div>
    </p>

    <p>
        <label for="tipo_vivienda">Tipo de vivienda *</label>
        <div class="campo-con-error">
            <select id="tipo_vivienda" name="tipo_vivienda" class="<?= $claseError('tipo_vivienda'); ?>">
                <option value="">Selecciona un tipo de vivienda...</option>
                <?php foreach ($listas['tipos_vivienda'] as $idTipo => $nombreTipo): ?>
                    <option value="<?= (int)$idTipo; ?>" <?= $valor('tipo_vivienda') === (string)$idTipo ? 'selected' : ''; ?>>
                        <?= e($nombreTipo); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $pintarError('tipo_vivienda'); ?>
        </div>
    </p>

    <p>
        <label for="titulo">Título *</label>
        <div class="campo-con-error">
            <input type="text" id="titulo" name="titulo"
                   value="<?= e($valor('titulo')); ?>" class="<?= $claseError('titulo'); ?>">
            <?php $pintarError('titulo'); ?>
        </div>
    </p>

    <p>
        <label for="descripcion">Descripción *</label>
        <div class="campo-con-error">
            <textarea id="descripcion" name="descripcion" rows="5" cols="50"
                      class="<?= $claseError('descripcion'); ?>"><?= e($valor('descripcion')); ?></textarea>
            <?php $pintarError('descripcion'); ?>
        </div>
    </p>

    <p>
        <label for="precio">Precio (€) *</label>
        <div class="campo-con-error">
            <input type="text" id="precio" name="precio" inputmode="decimal"
                   value="<?= e($valor('precio')); ?>" class="<?= $claseError('precio'); ?>">
            <?php $pintarError('precio'); ?>
        </div>
    </p>

    <p>
        <label for="ciudad">Ciudad *</label>
        <div class="campo-con-error">
            <input type="text" id="ciudad" name="ciudad"
                   value="<?= e($valor('ciudad')); ?>" class="<?= $claseError('ciudad'); ?>">
            <?php $pintarError('ciudad'); ?>
        </div>
    </p>

    <p>
        <label for="pais">País *</label>
        <div class="campo-con-error">
            <select id="pais" name="pais" class="<?= $claseError('pais'); ?>">
                <option value="">Selecciona un país...</option>
                <?php foreach ($listas['paises'] as $idPais => $nombrePais): ?>
                    <option value="<?= (int)$idPais; ?>" <?= $valor('pais') === (string)$idPais ? 'selected' : ''; ?>>
                        <?= e($nombrePais); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $pintarError('pais'); ?>
        </div>
    </p>

    <fieldset>
        <legend>Características</legend>

        <?php foreach ($camposCaracteristicas as $campo => $etiqueta): ?>
            <p>
                <label for="<?= e($campo); ?>"><?= e($etiqueta); ?></label>
                <div class="campo-con-error">
                    <input type="text" id="<?= e($campo); ?>" name="<?= e($campo); ?>"
                           inputmode="<?= $campo === 'superficie' ? 'decimal' : 'numeric'; ?>"
                           value="<?= e($valor($campo)); ?>" class="<?= $claseError($campo); ?>">
                    <?php $pintarError($campo); ?>
                </div>
            </p>
        <?php endforeach; ?>
    </fieldset>

    <button type="submit">
        <span class="material-symbols-outlined" aria-hidden="true"><?= $idAnuncio !== null ? 'save' : 'add_box'; ?></span>
        <?= e($textoBoton); ?>
    </button>
</form>
