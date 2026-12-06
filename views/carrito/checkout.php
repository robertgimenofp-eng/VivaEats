
<div class="container">
    
    <h1>Finalizar compra</h1>

    <h2>Resumen de tu pedido</h2>

    <?php foreach ($carrito as $item) { ?>

        <?php
        $articulo = $item['articulo'];

        if ($item['tipo'] === 'producto') {
            $nombre = $articulo->getNombre();
            $imagen = $articulo->getImagen();
        } else {
            $nombre = $articulo->getNombre();
            $imagen = $articulo->getImagen();
        }
        ?>

        <div class="checkout-item">

            <img
                src="public/img/productos/<?= htmlspecialchars($imagen ?? '', ENT_QUOTES, 'UTF-8') ?>"
                alt="<?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?>"
                width="100"
            >

            <div>
                <h3><?= htmlspecialchars($nombre, ENT_QUOTES, 'UTF-8') ?></h3>

                <p>
                    Precio unitario:
                    <?= number_format($item['precio'], 2, ',', '.') ?> €
                </p>

                <p>
                    Cantidad: <?= (int) $item['cantidad'] ?>
                </p>

                <p>
                    Subtotal:
                    <?= number_format($item['subtotal'], 2, ',', '.') ?> €
                </p>
            </div>

        </div>

        <hr>

    <?php } ?>

    <h2>
        Total del pedido:
        <?= number_format($totalCarrito, 2, ',', '.') ?> €
    </h2>

    <a href="?controller=carrito">
        Volver al carrito
    </a>

    <form action="?controller=carrito&action=confirmar" method="POST">
        <button type="submit" class="btn-submit-orange">
            Confirmar pedido
        </button>
    </form>

</div>
