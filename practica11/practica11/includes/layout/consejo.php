<?php
// Apartado "Consejo de compra/venta".
// Necesita la variable $consejo (lo que devuelve elegirConsejo()).
?>
<section id="consejo">
    <h2>Consejo de compra/venta</h2>

    <?php if ($consejo === null): ?>
        <p>Ahora mismo no hay consejos disponibles.</p>
    <?php else: ?>
        <article class="card consejo-<?= e(strtolower($consejo['importancia'])); ?>">
            <p>
                <b>Categoría:</b> <?= e($consejo['categoria']); ?> |
                <b>Importancia:</b> <?= e($consejo['importancia']); ?>
            </p>
            <p><?= e($consejo['descripcion']); ?></p>
        </article>
    <?php endif; ?>
</section>