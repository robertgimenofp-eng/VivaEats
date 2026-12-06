
<?php
// Escapar los datos para evitar problemas al mostrarlos.
?>

<div class="personalizar-page">

    <div class="personalizar-heading">
        <h1 class="personalizar-title">
            Personaliza tu producto
        </h1>

        <p class="personalizar-subtitle">
            Modifica los ingredientes de tu producto a tu gusto.
        </p>

        <h2>
            <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
        </h2>
    </div>

    <!-- Ingredientes actuales -->
    <section class="personalizar-section">

        <h3>Ingredientes incluidos</h3>

        <p>
            Estos son los ingredientes que lleva actualmente tu producto.
        </p>

        <div class="ingredientes-lista" id = "ingredientes-actuales">

            <?php if (!empty($ingredientesActuales)): ?>

                <?php foreach ($ingredientesActuales as $ingrediente): ?>

                    <div class="ingrediente-item" data-id="<?= (int) $ingrediente->getId()?>" data-precio="0">

                        <div class="ingrediente-info">
                            <span class="ingrediente-nombre">
                                <?= htmlspecialchars($ingrediente->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                            </span>
                        </div>

                        <button type="button" class="btn-ingrediente-quitar" data-id="<?= (int) $ingrediente->getId() ?>">
                            Quitar
                        </button>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>Este producto no tiene ingredientes asignados.</p>

            <?php endif; ?>

        </div>

    </section>

    <!-- Ingredientes disponibles -->
    <section class="personalizar-section">

        <h3>Ingredientes adicionales</h3>

        <p>
            Puedes añadir ingredientes compatibles con este producto.
        </p>

        <div class="ingredientes-lista" id = "ingredientes-disponibles">

            <?php if (!empty($ingredientesDisponibles)): ?>

                <?php foreach ($ingredientesDisponibles as $ingrediente): ?>

                    <div class="ingrediente-item" data-id="<?= (int) $ingrediente->getId()?>" data-precio="<?= (float) $ingrediente->getPrecioExtra() ?>">

                        <div class="ingrediente-info">

                            <span class="ingrediente-nombre">
                                <?= htmlspecialchars($ingrediente->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <span class="ingrediente-precio">
                                +<?= number_format((float) $ingrediente->getPrecioExtra(), 2, ',', '.') ?> €
                            </span>

                        </div>

                        <button type="button" class="btn-ingrediente-anadir">
                            Añadir
                        </button>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p>No hay ingredientes adicionales disponibles.</p>

            <?php endif; ?>

        </div>

    </section>

    <!-- Resumen del precio -->
    <section class="personalizar-resumen">

        <h3>Resumen del pedido</h3>

        <p>
            Precio base:
            <strong id = "precio-base" data-precio="<?= (float) $producto->getPrecio() ?>">
                <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €
            </strong>
        </p>

        <p>
            Precio de ingredientes adicionales:
            <strong id = "precio-extras">0,00 €</strong>
        </p>

        <p class="personalizar-total">
            Total:
            <strong id = "precio-total">
                <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €
            </strong>
        </p>

        <form action="?controller=carrito&action=add" method="POST" id="personalizacion-form">
            <input type="hidden" name="tipo" value="producto">
            <input type="hidden" name="id" value="<?= (int) $producto->getId() ?>">
            <div id="personalizacion-ingredientes"></div>

            <button type="submit" class="btn-submit-orange">
                Guardar personalización
            </button>
        </form>

    </section>

    <a class="personalizar-volver" href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>">
        Volver al producto
    </a>
<script src="/views/productos/personalizar.js"></script>
</div>
