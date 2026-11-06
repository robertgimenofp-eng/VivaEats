<h1>Detalle del producto</h1>
<p><a href="?controller=producto">Volver al listado</a></p>

<img src="public/img/productos/<?= htmlspecialchars($producto->getImagen(), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?>" width="200">
<p><strong>Nombre:</strong> <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Nombre de la categoría:</strong> <?= htmlspecialchars($producto->getCategoriaNombre(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Descripción:</strong> <?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Precio:</strong> <?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €</p>
<p><strong>Activo:</strong> <?= $producto->getActivo() ? 'Sí' : 'No' ?></p>

<p>
    <a href="?controller=producto&action=destroy&id=<?= (int) $producto->getId() ?>">Eliminar</a>
</p>
