<div class="container productos-page py-5">

    <!-- Cabecera del listado -->
    <div class="productos-heading text-center mb-5">
        <h1 class="productos-title">Tu comida sana con sabor</h1>
        <p class="productos-subtitle">
            Elige tus platos favoritos y descubre todo lo que VivaEats tiene para ti.
        </p>
    </div>
    <!-- Sección de ofertas -->
    
    <?php if (!empty($ofertas)) { ?>

        <section class="productos-categoria ofertas-section">

            <h2 class="productos-categoria-title">OFERTAS</h2>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

                <?php foreach ($ofertas as $oferta) { ?>

                    <div class="col">
                        <article class="producto-card">

                            <!-- Imagen y precio -->
                            <div class="producto-img-wrapper">

                                <img
                                    class="producto-img"
                                    src="public/img/productos/<?= htmlspecialchars($oferta->getImagen() ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                    alt="<?= htmlspecialchars($oferta->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                                    onerror="this.onerror=null; this.src='public/img/sin-imagen.webp';"
                                >

                                <span class="producto-precio">
                                    <?= number_format((float) $oferta->getValor(), 2, ',', '.') ?> €
                                </span>

                            </div>

                            <!-- Información de la oferta -->
                            <div class="producto-card-body">

                                <h3 class="producto-nombre">
                                    <?= htmlspecialchars($oferta->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                                <div class="producto-estado">
                                    <span class="estado-activo">
                                        Oferta disponible
                                    </span>
                                </div>

                                <!-- Acciones -->
                                <div class="producto-acciones">

                                    <a
                                        class="btn-producto-ver"
                                        href="?controller=producto&action=showOferta&id=<?= (int) $oferta->getId() ?>"
                                    >
                                        Ver producto
                                    </a>

                                </div>

                            </div>

                        </article>
                    </div>

                <?php } ?>

            </div>

        </section>

    <?php } ?>

    <?php if (empty($productos)) { ?>

        <div class="productos-empty text-center">
            <h3>¡Próximamente!</h3>
            <p>Estamos preparando nuestros productos. Vuelve pronto.</p>
        </div>

    <?php } else { ?>

        <?php
       // Se establece el orden en el que queremos mostrar las categorías.
        $productosPorCategoria = [
            'Burgers' => [],
            'Wraps & Bowl' => [],
            'Snacks' => [],
            'Bebidas' => []
        ];

        foreach ($productos as $producto) {
            $categoria = $producto->getCategoriaNombre() ?? 'Otros'; // si no tuviera categoria queda como "otros"

            if ($categoria === 'Wraps' || $categoria === 'Bowls') { // Agrupamos Wraps y Bowls en la misma categoría
                $productosPorCategoria['Wraps & Bowl'][] = $producto;
            } elseif (array_key_exists($categoria, $productosPorCategoria)) {// Si la categoría ya está en el array, añadimos el producto a esa categoría
                $productosPorCategoria[$categoria][] = $producto;
            }
        }

        // Eliminamos las categorías que no tengan productos para no mostrar posibles categorias vacias en la lista.
        $productosPorCategoria = array_filter($productosPorCategoria);
        ?>
        <!-- Se recorre el array de productos por categoría y se genera la sección correspondiente para cada categoría que tenga productos. -->
        <?php foreach ($productosPorCategoria as $categoria => $productosCategoria) { ?>

            <section class="productos-categoria">

                <h2 class="productos-categoria-title">
                    <?= htmlspecialchars($categoria, ENT_QUOTES, 'UTF-8') ?>
                </h2>

                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                    <!-- Se recorre el array de productos de la categoría actual y se genera la tarjeta correspondiente para cada producto. -->
                    <?php foreach ($productosCategoria as $producto) { ?>

                        <div class="col">
                            <article class="producto-card">

                                <!-- Imagen y precio -->
                                <div class="producto-img-wrapper">

                                    <img
                                        class="producto-img"
                                        src="public/img/productos/<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>"
                                        onerror="this.onerror=null; this.src='public/img/sin-imagen.webp';"
                                    >

                                    <span class="producto-precio">
                                        <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €
                                    </span>

                                </div>

                                <!-- Información del producto -->
                                <div class="producto-card-body">

                                    <h3 class="producto-nombre">
                                        <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                    </h3>

                                    <p class="producto-descripcion">
                                        <?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?>
                                    </p>

                                    <div class="producto-estado">
                                        <span class="<?= $producto->getActivo() ? 'estado-activo' : 'estado-inactivo' ?>">
                                            <?= $producto->getActivo() ? 'Disponible' : 'No disponible' ?>
                                        </span>
                                    </div>

                                    <!-- Acciones -->
                                    <div class="producto-acciones">

                                        <a
                                            class="btn-producto-ver"
                                            href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>"
                                        >
                                            Ver producto
                                        </a>

                                        <!-- <a
                                            class="btn-producto-eliminar"
                                            href="?controller=producto&action=destroy&id=<?= (int) $producto->getId() ?>"
                                            onclick="return confirm('¿Seguro que quieres eliminar este producto?')"
                                        >
                                            Eliminar
                                        </a> -->

                                    </div>

                                </div>

                            </article>
                        </div>

                    <?php } ?>

                </div>

            </section>

        <?php } ?>

    <?php } ?>

</div>