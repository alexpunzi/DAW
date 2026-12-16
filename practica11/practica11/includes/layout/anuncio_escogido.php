<?php

?>
<section id="anuncio-escogido">
    <h2>Selección de nuestros expertos</h2>

    <?php if ($escogido === null): ?>
        <p>Ahora mismo no hay anuncios escogidos por nuestros expertos.</p>
    <?php else: ?>
        <?php
        $anuncioEsc = $escogido['anuncio'];
        $altEsc = !empty($anuncioEsc['alternativo']) ? $anuncioEsc['alternativo'] : $anuncioEsc['titulo'];
        ?>
        <article class="card">
            <img src="<?= e(fotoAnuncio($anuncioEsc['foto_principal'])); ?>"
                alt="<?= e($altEsc); ?>"
                width="150"
                height="100">

            <h3>
                <a href="<?= e(urlPrivada('anuncio.php', ['id' => $anuncioEsc['id']])); ?>">
                    <?= e($anuncioEsc['titulo']); ?>
                </a>
            </h3>

            <p>
                <b><span class="material-symbols-outlined" aria-hidden="true">location_on</span> Localización</b>
                <?= e($anuncioEsc['ciudad']); ?>, <?= e($anuncioEsc['pais']); ?>
            </p>

            <p>
                <b><span class="material-symbols-outlined" aria-hidden="true">euro</span> Precio</b>
                <?= euros($anuncioEsc['precio']); ?>
            </p>

            <blockquote>
                <p>“<?= e($escogido['comentario']); ?>”</p>
            </blockquote>
            <p><b><?= e($escogido['experto']); ?></b> opina sobre este anuncio.</p>
        </article>
    <?php endif; ?>
</section>