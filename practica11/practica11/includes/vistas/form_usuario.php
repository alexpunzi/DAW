<?php
//formulario de usuario compartido por registro.php y mis_datos.php.

$esEdicion    = ($modo ?? 'registro') === 'edicion';
$errores      = $errores ?? [];
$datosPrevios = $datosPrevios ?? [];

$pintarError = static function (string $campo) use ($errores): void {
    if (!empty($errores[$campo])) {
        echo '<span class="error-text">' . e($errores[$campo]) . '</span>';
    }
};
$claseError = static fn(string $campo): string => !empty($errores[$campo]) ? 'input-error' : '';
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

<form id="form_registro" action="<?= e($actionForm); ?>" method="post" enctype="multipart/form-data" novalidate>

    <p>
        <label for="nombre">
            <span class="material-symbols-outlined" aria-hidden="true">person</span>
            Nombre de usuario *
        </label>
        <div class="campo-con-error">
            <input type="text" id="nombre" name="nombre"
                value="<?= e($datosPrevios['nombre'] ?? ''); ?>"
                class="<?= $claseError('nombre'); ?>"
                data-ayuda="ayuda_nombre" aria-describedby="ayuda_nombre">
            <small id="ayuda_nombre" class="ayuda">
                3 a 15 caracteres: letras inglesas y números. No puede empezar por número.
            </small>
            <?php $pintarError('nombre'); ?>
        </div>
    </p>

    <?php if (!$esEdicion): ?>
    <p>
        <label for="apellidos">
            <span class="material-symbols-outlined" aria-hidden="true">badge</span>
            Apellido/s *
        </label>
        <div class="campo-con-error">
            <input type="text" id="apellidos" name="apellidos"
                value="<?= e($datosPrevios['apellidos'] ?? ''); ?>"
                class="<?= $claseError('apellidos'); ?>"
                data-ayuda="ayuda_apellidos" aria-describedby="ayuda_apellidos">
            <small id="ayuda_apellidos" class="ayuda">
                Escribe al menos un apellido. Solo letras (con tildes), espacios y guiones.
            </small>
            <?php $pintarError('apellidos'); ?>
        </div>
    </p>
    <?php endif; ?>

    <p>
        <label for="email">
            <span class="icono-unicode" aria-hidden="true">&#9993;</span>
            Email *
        </label>
        <div class="campo-con-error">
            <input type="text" id="email" name="email"
                value="<?= e($datosPrevios['email'] ?? ''); ?>"
                class="<?= $claseError('email'); ?>"
                data-ayuda="ayuda_email" aria-describedby="ayuda_email">
            <small id="ayuda_email" class="ayuda">
                Formato: parte-local@dominio (ej.: ana.lopez@ua.es).
            </small>
            <?php $pintarError('email'); ?>
        </div>
    </p>

    <p>
        <label for="password">
            <span class="material-symbols-outlined" aria-hidden="true">lock</span>
            <?= $esEdicion ? 'Nueva contraseña (dejar vacía para mantener la actual)' : 'Contraseña *'; ?>
        </label>
        <div class="campo-con-error">
            <input type="password" id="password" name="password" autocomplete="new-password"
                class="<?= $claseError('password'); ?>"
                data-ayuda="ayuda_password" aria-describedby="ayuda_password">
            <small id="ayuda_password" class="ayuda">
                6 a 15 caracteres: letras inglesas, números, - y _. Al menos una mayúscula,
                una minúscula y un número.
            </small>
            <?php $pintarError('password'); ?>
        </div>
    </p>

    <p>
        <label for="confirmar_password">
            <span class="material-symbols-outlined" aria-hidden="true">lock</span>
            <?= $esEdicion ? 'Repetir nueva contraseña' : 'Repetir contraseña *'; ?>
        </label>
        <div class="campo-con-error">
            <input type="password" id="confirmar_password" name="confirmar_password" autocomplete="new-password"
                class="<?= $claseError('confirmar_password'); ?>"
                data-ayuda="ayuda_confirmar" aria-describedby="ayuda_confirmar">
            <small id="ayuda_confirmar" class="ayuda">
                Escríbela otra vez, igual que arriba.
            </small>
            <?php $pintarError('confirmar_password'); ?>
        </div>
    </p>

    <p>
        <label for="sexo">Sexo *</label>
        <div class="campo-con-error">
            <select id="sexo" name="sexo" class="<?= $claseError('sexo'); ?>">
                <option value="">Selecciona una opción...</option>
                <option value="2" <?= ((string)($datosPrevios['sexo'] ?? '') === '2') ? 'selected' : ''; ?>>Mujer</option>
                <option value="1" <?= ((string)($datosPrevios['sexo'] ?? '') === '1') ? 'selected' : ''; ?>>Hombre</option>
            </select>
            <?php $pintarError('sexo'); ?>
        </div>
    </p>

    <p>
        <label for="fecha_nacimiento">Fecha nacimiento *</label>
        <div class="campo-con-error">
            <?php
            // La BD guarda AAAA-MM-DD; en el formulario se muestra DD/MM/AAAA
            $fechaMostrar = (string)($datosPrevios['fecha_nacimiento'] ?? '');
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $fechaMostrar, $m)) {
                $fechaMostrar = $m[3] . '/' . $m[2] . '/' . $m[1];
            }
            ?>
            <input type="text" id="fecha_nacimiento" name="fecha_nacimiento" placeholder="DD/MM/AAAA"
                value="<?= e($fechaMostrar); ?>"
                class="<?= $claseError('fecha_nacimiento'); ?>"
                data-ayuda="ayuda_fecha" aria-describedby="ayuda_fecha">
            <small id="ayuda_fecha" class="ayuda">
                Formato DD/MM/AAAA (ej.: 15/05/2000). Debes tener 18 años cumplidos.
            </small>
            <?php $pintarError('fecha_nacimiento'); ?>
        </div>
    </p>

    <p>
        <label for="ciudad">Ciudad de residencia</label>
        <div class="campo-con-error">
            <input type="text" id="ciudad" name="ciudad"
                value="<?= e($datosPrevios['ciudad'] ?? ''); ?>"
                class="<?= $claseError('ciudad'); ?>">
            <?php $pintarError('ciudad'); ?>
        </div>
    </p>

    <p>
        <label for="pais">País de residencia</label>
        <div class="campo-con-error">
            <select id="pais" name="pais" class="<?= $claseError('pais'); ?>">
                <option value="">Selecciona un país...</option>
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= (int)$pais['id']; ?>"
                        <?= ((int)($datosPrevios['pais'] ?? 0) === (int)$pais['id']) ? 'selected' : ''; ?>>
                        <?= e($pais['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php $pintarError('pais'); ?>
        </div>
    </p>

    <p>
        <label for="foto">Foto de Perfil (opcional; JPG, PNG, GIF o WEBP, máximo 5 MB)</label>
        <div class="campo-con-error">
            <?php if ($esEdicion): ?>
                <img src="<?= e(fotoPerfil($datosPrevios['foto'] ?? null)); ?>" alt="Tu foto de perfil actual" width="90" height="90">
            <?php endif; ?>
            <input type="file" id="foto" name="foto" accept="image/*" class="<?= $claseError('foto'); ?>">
            <?php $pintarError('foto'); ?>
        </div>
    </p>

    <?php if ($esEdicion && !empty($datosPrevios['foto']) && $datosPrevios['foto'] !== FOTO_PERFIL_DEFECTO): ?>
        <p>
            <label for="quitar_foto">
                <input type="checkbox" id="quitar_foto" name="quitar_foto" value="1">
                Quitar mi foto actual y usar la imagen por defecto
            </label>
        </p>
    <?php endif; ?>

    <?php if ($esEdicion): ?>
        <p>
            <label for="password_actual">
                <span class="material-symbols-outlined" aria-hidden="true">key</span>
                Contraseña actual * (para confirmar los cambios)
            </label>
            <div class="campo-con-error">
                <input type="password" id="password_actual" name="password_actual" autocomplete="current-password"
                    class="<?= $claseError('password_actual'); ?>">
                <?php $pintarError('password_actual'); ?>
            </div>
        </p>
    <?php endif; ?>

    <button type="submit">
        <span class="material-symbols-outlined" aria-hidden="true">
            <?= $esEdicion ? 'save' : 'person_add'; ?>
        </span>
        <?= $esEdicion ? 'Guardar cambios' : 'Registrarse'; ?>
    </button>

</form>
