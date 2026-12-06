
<?php
$precioOriginal = 0;

foreach ($oferta->getProductos() as $productoOferta) {
    $precioOriginal += (float) $productoOferta['precio'];
}

$precioOferta = (float) $oferta->getValor();
$ahorro = $precioOriginal - $precioOferta;
?>

<div class="container producto-detalle-page">

    <!-- Volver al listado -->
    <div class="producto-volver">
        <a href="?controller=producto">Volver al listado</a>
    </div>

    <!-- Detalle de la oferta -->
    <article class="producto-detalle-card">

        <!-- Imagen -->
        <div class="producto-detalle-imagen">
            <img
                src="public/img/productos/<?= htmlspecialchars($oferta->getImagen() ?? '', ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($oferta->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                onerror="this.onerror=null; this.src='public/img/sin-imagen.webp';"
            >
        </div>

        <!-- Información -->
        <div class="producto-detalle-info">

            <span class="producto-detalle-categoria">
                Oferta especial
            </span>

            <h1 class="producto-detalle-nombre">
                <?= htmlspecialchars($oferta->getNombre(), ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <p class="producto-detalle-descripcion">
                <?= htmlspecialchars($oferta->getDescripcion() ?? '', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <!-- Productos incluidos -->
            <h3>Productos incluidos</h3>

            <ul class="oferta-productos">
                <?php foreach ($oferta->getProductos() as $productoOferta) { ?>
                    <li>
                        <strong>
                            <?= htmlspecialchars($productoOferta['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </strong>

                        - <?= number_format((float) $productoOferta['precio'], 2, ',', '.') ?> €
                    </li>
                <?php } ?>
            </ul>

            <!-- Precios -->
            <div class="producto-detalle-precio">

                <span class="precio-original">
                    <?= number_format($precioOriginal, 2, ',', '.') ?> €
                </span>

                <?= number_format($precioOferta, 2, ',', '.') ?> €

            </div>

            <?php if ($ahorro > 0) { ?>
                <p class="oferta-ahorro">
                    ¡Ahorras <?= number_format($ahorro, 2, ',', '.') ?> €!
                </p>
            <?php } ?>

            <!-- Disponibilidad -->
            <div class="producto-detalle-estado">
                <span class="estado-activo">
                    Oferta disponible
                </span>
            </div>

            <!-- Añadir al carrito -->
            <div class="producto-detalle-acciones">
                <form action="?controller=carrito&action=add" method="POST">
                    <input type="hidden" name="tipo" value="oferta">
                    <input type="hidden" name="id" value="<?= (int) $oferta->getId() ?>">

                    <button type="submit" class="btn-submit-orange">
                        Añadir al carrito
                    </button>
                </form>
            </div>

        </div>

    </article>

</div>
