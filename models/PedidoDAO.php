
<?php

require_once("config/dataBase.php");

class PedidoDAO
{
    public static function crearPedido($usuarioId, $subtotal, $descuento, $total, $articulos)
    {
        $con = DataBase::connect();

        // Insertar el pedido principal
        $sql = "INSERT INTO pedidos
                (usuario_id, subtotal, descuento, total)
                VALUES (?, ?, ?, ?)";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param(
            "iddd",
            $usuarioId,
            $subtotal,
            $descuento,
            $total
        );

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $pedidoId = $con->insert_id;
        $stmt->close();

        // Preparar la inserción de los detalles
        $sqlDetalle = "INSERT INTO pedido_detalle
            (pedido_id, producto_id, oferta_id, nombre_producto,
             precio_unitario, cantidad, subtotal)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmtDetalle = $con->prepare($sqlDetalle);

        if (!$stmtDetalle) {
            $con->close();
            return false;
        }

        // Insertar cada artículo
        foreach ($articulos as $articulo) {

            $productoId = null;
            $ofertaId = null;

            if ($articulo['tipo'] === 'producto') {
                $productoId = (int) $articulo['id'];
            } else {
                $ofertaId = (int) $articulo['id'];
            }

            $nombre = $articulo['nombre'];
            $precio = $articulo['precio'];
            $cantidad = $articulo['cantidad'];
            $subtotalDetalle = $precio * $cantidad;

            $stmtDetalle->bind_param(
                "iiisdid",
                $pedidoId,
                $productoId,
                $ofertaId,
                $nombre,
                $precio,
                $cantidad,
                $subtotalDetalle
            );

            if (!$stmtDetalle->execute()) {
                $stmtDetalle->close();
                $con->close();
                return false;
            }
        }

        $stmtDetalle->close();
        $con->close();

        return $pedidoId;
    }


    public static function getAllAdmin()
    {
        $con = DataBase::connect();

        $sql = "SELECT
                    p.id,
                    p.usuario_id,
                    u.nombre AS nombre_usuario,
                    u.email AS email_usuario,
                    p.estado,
                    p.fecha_pedido,
                    p.subtotal,
                    p.descuento,
                    p.total,
                    p.metodo_pago,
                    p.estado_pago
                FROM pedidos p
                INNER JOIN usuarios u ON p.usuario_id = u.id
                ORDER BY p.fecha_pedido DESC";

        $resultado = $con->query($sql);

        if (!$resultado) {
            $con->close();
            return false;
        }

        $pedidos = [];

        while ($pedido = $resultado->fetch_assoc()) {
            $pedidos[] = $pedido;
        }

        $con->close();

        return $pedidos;
    }


    public static function getDetalles($pedidoId)
    {
        $con = DataBase::connect();

        $sql = "SELECT
                    id,
                    pedido_id,
                    producto_id,
                    oferta_id,
                    nombre_producto,
                    precio_unitario,
                    cantidad,
                    subtotal
                FROM pedido_detalle
                WHERE pedido_id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("i", $pedidoId);

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $resultado = $stmt->get_result();

        $detalles = [];

        while ($detalle = $resultado->fetch_assoc()) {
            $detalles[] = $detalle;
        }

        $stmt->close();
        $con->close();

        return $detalles;
    }


    public static function actualizarEstado($id, $estado)
    {
        $con = DataBase::connect();

        $sql = "UPDATE pedidos SET estado = ? WHERE id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("si", $estado, $id);

        $resultado = $stmt->execute();

        $stmt->close();
        $con->close();

        return $resultado;
    }



    public static function eliminarDetalle($detalleId, $pedidoId)
    {
        $con = DataBase::connect();

        // Eliminar la línea del pedido
        $sql = "DELETE FROM pedido_detalle
                WHERE id = ? AND pedido_id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("ii", $detalleId, $pedidoId);

        if (!$stmt->execute() || $stmt->affected_rows === 0) {
            $stmt->close();
            $con->close();
            return false;
        }

        $stmt->close();

        // Recalcular subtotal y total del pedido
        $sql = "UPDATE pedidos
                SET subtotal = (
                    SELECT COALESCE(SUM(subtotal), 0)
                    FROM pedido_detalle
                    WHERE pedido_id = ?
                ),
                total = GREATEST(0, (
                    SELECT COALESCE(SUM(subtotal), 0)
                    FROM pedido_detalle
                    WHERE pedido_id = ?
                ) - descuento)
                WHERE id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("iii", $pedidoId, $pedidoId, $pedidoId);

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $stmt->close();

        // Obtener los importes actualizados
        $sql = "SELECT subtotal, descuento, total
                FROM pedidos
                WHERE id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $importes = $resultado->fetch_assoc();

        $stmt->close();
        $con->close();

        return $importes;
    }

    public static function agregarDetalle($pedidoId, $tipo, $id, $cantidad)
    { 
        $con = DataBase::connect();

        // Obtener los datos del producto o de la oferta
        if ($tipo === 'producto') {

            $sql = "SELECT nombre, precio
                    FROM productos
                    WHERE id = ? AND activo = 1";

        } elseif ($tipo === 'oferta') {

            $sql = "SELECT nombre, valor AS precio
                    FROM ofertas
                    WHERE id = ? AND activa = 1
                    AND tipo = 'combo'
                    AND fecha_inicio <= NOW()
                    AND (fecha_fin IS NULL OR fecha_fin >= NOW())";

        } else {
            $con->close();
            return false;
        }

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $articulo = $resultado->fetch_assoc();

        $stmt->close();

        if (!$articulo) {
            $con->close();
            return false;
        }

        $nombre = $articulo['nombre'];
        $precio = (float) $articulo['precio'];
        $subtotalLinea = $precio * $cantidad;

        $productoId = null;
        $ofertaId = null;

        if ($tipo === 'producto') {
            $productoId = $id;
        } else {
            $ofertaId = $id;
        }

        // Insertar la nueva línea
        $sql = "INSERT INTO pedido_detalle
                (pedido_id, producto_id, oferta_id, nombre_producto,
                precio_unitario, cantidad, subtotal)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param(
            "iiisdid",
            $pedidoId,
            $productoId,
            $ofertaId,
            $nombre,
            $precio,
            $cantidad,
            $subtotalLinea
        );

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $stmt->close();

        // Actualizar los importes del pedido
        $sql = "UPDATE pedidos
                SET subtotal = (
                    SELECT SUM(subtotal)
                    FROM pedido_detalle
                    WHERE pedido_id = ?
                ),
                total = GREATEST(0, (
                    SELECT SUM(subtotal)
                    FROM pedido_detalle
                    WHERE pedido_id = ?
                ) - descuento)
                WHERE id = ?";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("iii", $pedidoId, $pedidoId, $pedidoId);

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $stmt->close();
        $con->close();

        return true;
    }
    public static function getPedidosUsuario($usuarioId)
    {
        $con = DataBase::connect();

        $sql = "SELECT
                    id,
                    estado,
                    fecha_pedido,
                    subtotal,
                    descuento,
                    total,
                    estado_pago
                FROM pedidos
                WHERE usuario_id = ?
                ORDER BY fecha_pedido DESC";

        $stmt = $con->prepare($sql);

        if (!$stmt) {
            $con->close();
            return false;
        }

        $stmt->bind_param("i", $usuarioId);

        if (!$stmt->execute()) {
            $stmt->close();
            $con->close();
            return false;
        }

        $resultado = $stmt->get_result();

        $pedidos = [];

        while ($pedido = $resultado->fetch_assoc()) {
            $pedidos[] = $pedido;
        }

        $stmt->close();
        $con->close();

        return $pedidos;
    }


}
