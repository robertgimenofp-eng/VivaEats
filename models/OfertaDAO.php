
<?php

require_once("config/dataBase.php");
require_once("models/Oferta.php");

class OfertaDAO
{
    public static function getAll()
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("
            SELECT
                o.id AS oferta_id,
                o.nombre AS oferta_nombre,
                o.descripcion AS oferta_descripcion,
                o.tipo,
                o.valor,
                o.imagen,
                o.fecha_inicio,
                o.fecha_fin,
                o.activa,

                p.id AS producto_id,
                p.nombre AS producto_nombre,
                p.descripcion AS producto_descripcion,
                p.precio AS producto_precio,
                p.imagen AS producto_imagen,
                p.categoria_id,
                c.nombre AS categoria_nombre

            FROM ofertas o

            LEFT JOIN oferta_producto op
                ON o.id = op.oferta_id

            LEFT JOIN productos p
                ON op.producto_id = p.id

            LEFT JOIN categorias c
                ON p.categoria_id = c.id

            WHERE o.activa = 1
              AND o.tipo = 'combo'
              AND o.fecha_inicio <= NOW()
              AND (o.fecha_fin IS NULL OR o.fecha_fin >= NOW())

            ORDER BY o.id, p.id
        ");

        $stmt->execute();
        $result = $stmt->get_result();

        $ofertas = [];

        while ($fila = $result->fetch_assoc()) {

            $id = $fila['oferta_id'];

            if (!isset($ofertas[$id])) {
                $oferta = new Oferta(
                    $fila['oferta_nombre'],
                    $fila['oferta_descripcion'],
                    $fila['tipo'],
                    $fila['valor'],
                    $fila['imagen'],
                    $fila['fecha_inicio'],
                    $fila['fecha_fin'],
                    $fila['activa']
                );

                $oferta->setId($id);

                $ofertas[$id] = $oferta;
            }

            // Añadir los productos de la oferta
            if ($fila['producto_id'] !== null) {
                $producto = [
                    'id' => $fila['producto_id'],
                    'nombre' => $fila['producto_nombre'],
                    'descripcion' => $fila['producto_descripcion'],
                    'precio' => $fila['producto_precio'],
                    'imagen' => $fila['producto_imagen'],
                    'categoria_id' => $fila['categoria_id'],
                    'categoria_nombre' => $fila['categoria_nombre']
                ];

                $productos = $ofertas[$id]->getProductos();
                $productos[] = $producto;

                $ofertas[$id]->setProductos($productos);
            }
        }

        $stmt->close();
        $con->close();

        return array_values($ofertas);
    }

    public static function getById($id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("
            SELECT
                o.id AS oferta_id,
                o.nombre AS oferta_nombre,
                o.descripcion AS oferta_descripcion,
                o.tipo,
                o.valor,
                o.imagen,
                o.fecha_inicio,
                o.fecha_fin,
                o.activa,
                p.id AS producto_id,
                p.nombre AS producto_nombre,
                p.descripcion AS producto_descripcion,
                p.precio AS producto_precio,
                p.imagen AS producto_imagen,
                p.categoria_id,
                c.nombre AS categoria_nombre
            FROM ofertas o
            LEFT JOIN oferta_producto op ON o.id = op.oferta_id
            LEFT JOIN productos p ON op.producto_id = p.id
            LEFT JOIN categorias c ON p.categoria_id = c.id
            WHERE o.id = ?
            AND o.activa = 1
            AND o.tipo = 'combo'
            AND o.fecha_inicio <= NOW()
            AND (o.fecha_fin IS NULL OR o.fecha_fin >= NOW())
            ORDER BY p.id
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();

        $oferta = null;

        while ($fila = $result->fetch_assoc()) {

            if ($oferta === null) {

                $oferta = new Oferta(
                    $fila['oferta_nombre'],
                    $fila['oferta_descripcion'],
                    $fila['tipo'],
                    $fila['valor'],
                    $fila['imagen'],
                    $fila['fecha_inicio'],
                    $fila['fecha_fin'],
                    $fila['activa']
                );

                $oferta->setId($fila['oferta_id']);
            }

            if ($fila['producto_id'] !== null) {

                $producto = [
                    'id' => $fila['producto_id'],
                    'nombre' => $fila['producto_nombre'],
                    'descripcion' => $fila['producto_descripcion'],
                    'precio' => $fila['producto_precio'],
                    'imagen' => $fila['producto_imagen'],
                    'categoria_id' => $fila['categoria_id'],
                    'categoria_nombre' => $fila['categoria_nombre']
                ];

                $productos = $oferta->getProductos();
                $productos[] = $producto;

                $oferta->setProductos($productos);
            }
        }

        $stmt->close();
        $con->close();

        return $oferta;
    }

    public static function getAllActivas()
    {
        $con = DataBase::connect();

        $sql = "SELECT
                    id,
                    nombre,
                    descripcion,
                    tipo,
                    valor,
                    imagen,
                    fecha_inicio,
                    fecha_fin
                FROM ofertas
                WHERE activa = 1
                AND fecha_inicio <= NOW()
                AND (fecha_fin IS NULL OR fecha_fin >= NOW())
                ORDER BY nombre ASC";

        $resultado = $con->query($sql);

        if (!$resultado) {
            $con->close();
            return false;
        }

        $ofertas = [];

        while ($oferta = $resultado->fetch_assoc()) {
            $ofertas[] = $oferta;
        }

        $con->close();

        return $ofertas;
    }

}
