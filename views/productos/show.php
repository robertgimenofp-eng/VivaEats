
<div class="container producto-detalle-page">

    <!-- Enlace para volver al listado -->
    <div class="producto-volver">
        <a href="?controller=producto"> Volver al listado</a>
    </div>

    <!-- Tarjeta de detalle del producto -->
    <article class="producto-detalle-card">

        <!-- Imagen del producto -->
        <div class="producto-detalle-imagen">
            <img
                src="public/img/productos/<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                onerror="this.onerror=null; this.src='public/img/sin-imagen.webp';"
            >
        </div>

        <!-- Información del producto -->
        <div class="producto-detalle-info">

            <span class="producto-detalle-categoria">
                <?= htmlspecialchars($producto->getCategoriaNombre(), ENT_QUOTES, 'UTF-8') ?>
            </span>

            <h1 class="producto-detalle-nombre">
                <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <p class="producto-detalle-descripcion">
                <?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?>
            </p>

            <div class="producto-detalle-precio">
                <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €
            </div>

            <!-- Disponibilidad -->
            <div class="producto-detalle-estado">
                <span class="<?= $producto->getActivo() ? 'estado-activo' : 'estado-inactivo' ?>">
                    <?= $producto->getActivo() ? 'Disponible' : 'No disponible' ?>
                </span>
            </div>
            <!-- Botón para personalizar el producto -->
            <div class="producto-detalle-acciones">
                <a href="?controller=producto&action=showIngredientes&id=<?= (int) $producto->getId() ?>"
                class="btn-submit-orange">
                    Personalizar
                </a>
            </div>
            <!-- Añadir al carrito -->
            <div class="producto-detalle-acciones">
                <form action="?controller=carrito&action=add" method="POST">
                    <input type="hidden" name="tipo" value="producto">
                    <input type="hidden" name="id" value="<?= (int) $producto->getId() ?>">

                    <button type="submit" class="btn-submit-orange">
                        Añadir al carrito
                    </button>
                </form>
            </div>

        </div>

    </article>

</div>
