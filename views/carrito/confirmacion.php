
<div class="container">
    <div class="confirmacion-pedido">

        <h1>¡Pedido realizado correctamente!</h1>

        <p>Gracias por confiar en VivaEats.</p>

        <p>
            Tu pedido se ha registrado correctamente.
        </p>

        <?php if (isset($_SESSION['ultimo_pedido'])): ?>
            <h2>
                Número de pedido:
                #<?= (int) $_SESSION['ultimo_pedido'] ?>
            </h2>
        <?php endif; ?>

        <a href="?controller=producto" class="btn-submit-orange">
            Volver a la tienda
        </a>

    </div>
</div>
