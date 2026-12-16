<?php

require_once __DIR__ . '/includes/bootstrap.php'; 

$usuario = requiereUsuario(); 
$anuncios = anunciosDeUsuario((int)$usuario['id']);

$totalAnuncios = count($anuncios); 
$totalFotos = array_sum(array_column($anuncios, 'num_fotos')); 
$error = flash_get('baja_error'); 

$title = 'Darme de Baja'; 
$esPartePrivada = true; 

require_once __DIR__ . "/includes/layout/cabecera.php";
require_once __DIR__ . "/includes/layout/inicio.php";
?>

<section>
    <h2>Darme de Baja</h2>

    <section class="alerta-error" role="alert">
        <p>
            <strong>Atención:</strong> si te das de baja se eliminarán definitivamente tu cuenta,
            todos tus anuncios con sus fotos y todos los mensajes que has enviado o recibido.
            Esta operación no se puede deshacer.
        </p>
    </section>

    <h3>Resumen de la información que se eliminará</h3>
    <?php if ($totalAnuncios === 0): ?>
        <p>No tienes ningún anuncio publicado.</p>
    <?php else: ?>
        <table>
            <caption>Tus anuncios</caption>
            <thead>
                <tr>
                    <th scope="col">Anuncio</th>
                    <th scope="col">Número de fotos</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($anuncios as $a): ?>
                    <tr>
                        <th scope="row"><?= e($a['titulo']); ?></th>
                        <td><?= (int)$a['num_fotos']; ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th scope="row">Total: <?= $totalAnuncios; ?> anuncio(s)</th>
                    <td><?= (int)$totalFotos; ?> foto(s)</td>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
    <p>
        <strong>Total de anuncios:</strong> <?= $totalAnuncios; ?> ·
        <strong>Total de fotos:</strong> <?= (int)$totalFotos; ?>
    </p>
    <form action="includes/procesadores/respuesta_darme_baja.php" method="post" novalidate>
        <p>
            <label for="password_actual">Escribe tu contraseña actual para confirmar la baja *</label>
            <div class="campo-con-error">
                <input type="password" id="password_actual" name="password_actual"
                       class="<?= $error ? 'input-error' : ''; ?>">
                <?php if ($error): ?>
                    <span class="error-text"><?= e($error); ?></span>
                <?php endif; ?>
            </div>
        </p>
        <button type="submit">
            <span class="material-symbols-outlined" aria-hidden="true">delete_forever</span>
            Sí, eliminar mi cuenta
        </button>
        <a href="<?= e(urlPrivada('mis_datos.php')); ?>">Cancelar</a>
    </form>
</section>
<?php require_once __DIR__ . "/includes/layout/pie.php"; ?>
