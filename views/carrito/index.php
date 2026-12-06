
<div class="container">
    <h1>Mi carrito</h1>
    <a href="?controller=producto&action=index" class="btn-submit-orange">
        Volver a la carta
    </a>

    <?php if (empty($carrito)) { ?>

        <p>Tu carrito está vacío.</p>

    <?php } else { ?>

        <?php foreach ($carrito as $item) { ?>

            <?php
            $articulo = $item['articulo'];

            if ($item['tipo'] === 'producto') {
                $nombre = $articulo->getNombre();
                $precio = (float) $articulo->getPrecio();
                $imagen = $articulo->getImagen();
                foreach ($item['ingredientes_extra'] as $extra) {
                    $precio += (float) $extra['precio'];
                }
            } else {
                $nombre = $articulo->getNombre();
                $precio = (float) $articulo->getValor();
                $imagen = $articulo->getImagen();
            }

            $subtotal = $precio * $item['cantidad'];
            ?>

            <div class="carrito-item">

                <img
                    src="public/img/productos/<?= htmlspecialchars($imagen ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    alt="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
                    width="120"
                >

                <h3><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h3>

                <?php if (!empty($item['ingredientes_extra'])): ?>
                    <p>
                        Ingredientes añadidos:
                        <?= htmlspecialchars(implode(', ', array_column($item['ingredientes_extra'], 'nombre')), ENT_QUOTES, 'UTF-8') ?>
                    </p>
                <?php endif; ?>

                <p>Precio: <?= number_format($precio, 2, ',', '.') ?> €</p>

                <p>Cantidad: <?= (int) $item['cantidad'] ?></p>

                <div class="carrito-cantidad">

                    <form action="?controller=carrito&action=update" method="POST">
                        <input type="hidden" name="clave"
                            value="<?= htmlspecialchars($item['clave'], ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="cantidad"
                            value="<?= (int) $item['cantidad'] - 1 ?>">

                        <button type="submit">−</button>
                    </form>

                    <span><?= (int) $item['cantidad'] ?></span>

                    <form action="?controller=carrito&action=update" method="POST">
                        <input type="hidden" name="clave"
                            value="<?= htmlspecialchars($item['clave'], ENT_QUOTES, 'UTF-8') ?>">

                        <input type="hidden" name="cantidad"
                            value="<?= (int) $item['cantidad'] + 1 ?>">

                        <button type="submit">+</button>
                    </form>

                </div>

                <form action="?controller=carrito&action=update" method="POST">
                    <input type="hidden" name="clave"
                        value="<?= htmlspecialchars($item['clave'], ENT_QUOTES, 'UTF-8') ?>">

                    <input type="hidden" name="cantidad" value="0">

                    <button type="submit">Eliminar</button>
                </form>


                <p>Subtotal: <?= number_format($subtotal, 2, ',', '.') ?> €</p>

            </div>

        <?php } ?>
        <?php
        $totalCarrito = 0;

        foreach ($carrito as $item) {
            $articulo = $item['articulo'];

            $precio = $item['tipo'] === 'producto'
                ? (float) $articulo->getPrecio()
                : (float) $articulo->getValor();

            if ($item['tipo'] === 'producto') {
                foreach ($item['ingredientes_extra'] as $extra) {
                    $precio += (float) $extra['precio'];
                }
            }

            $totalCarrito += $precio * $item['cantidad'];
        }
        ?>

        <h2>
            Total: <?= number_format($totalCarrito, 2, ',', '.') ?> €
        </h2>
        <a href="?controller=carrito&action=checkout" class="btn-submit-orange">
            Finalizar compra
        </a>
    <?php } ?>
</div>
