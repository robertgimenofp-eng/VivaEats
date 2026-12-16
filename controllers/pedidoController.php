<?php

require_once("models/PedidoDAO.php");

class pedidoController
{
    public function api()
    {
        // Comprobar que el usuario sea administrador
        if (
            !isset($_SESSION['usuario']) ||
            $_SESSION['usuario']['rol'] !== 'admin'
        ) {
            http_response_code(403);
            echo json_encode(['error' => 'Acceso no autorizado']);
            exit;
        }

        $metodo = $_SERVER['REQUEST_METHOD'];

        switch ($metodo) {

            case 'GET':

                if (isset($_GET['usuario_id'])) {

                    $usuarioId = filter_var($_GET['usuario_id'], FILTER_VALIDATE_INT);

                    if ($usuarioId === false || $usuarioId <= 0) {
                        http_response_code(400);
                        echo json_encode(['error' => 'ID de usuario no válido']);
                        exit;
                    }

                    $pedidos = PedidoDAO::getPedidosUsuario($usuarioId);

                    if ($pedidos !== false) {
                        echo json_encode($pedidos);
                    } else {
                        http_response_code(500);
                        echo json_encode(['error' => 'No se pudo obtener el historial']);
                    }

                } elseif (isset($_GET['id'])) {

                    $pedidoId = filter_var($_GET['id'], FILTER_VALIDATE_INT);

                    if ($pedidoId === false || $pedidoId <= 0) {
                        http_response_code(400);
                        echo json_encode(['error' => 'ID de pedido no válido']);
                        exit;
                    }

                    $detalles = PedidoDAO::getDetalles($pedidoId);

                    if ($detalles !== false) {
                        echo json_encode($detalles);
                    } else {
                        http_response_code(500);
                        echo json_encode(['error' => 'No se pudieron obtener los detalles']);
                    }

                } else {

                    $pedidos = PedidoDAO::getAllAdmin();

                    if ($pedidos !== false) {
                        echo json_encode($pedidos);
                    } else {
                        http_response_code(500);
                        echo json_encode(['error' => 'No se pudieron obtener los pedidos']);
                    }
                }

                exit;

                break;
            
            case 'POST':

                $datos = json_decode(file_get_contents("php://input"), true); // Decodificar el JSON recibido mediante HTTP POST

                if (
                    !isset($datos['pedido_id']) ||
                    !isset($datos['tipo']) ||
                    !isset($datos['id']) ||
                    !isset($datos['cantidad'])
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Faltan datos del artículo']);
                    break;
                }

                $pedidoId = filter_var($datos['pedido_id'], FILTER_VALIDATE_INT);
                $id = filter_var($datos['id'], FILTER_VALIDATE_INT);
                $cantidad = filter_var($datos['cantidad'], FILTER_VALIDATE_INT);
                $tipo = $datos['tipo'];

                if (
                    $pedidoId === false || $pedidoId <= 0 ||
                    $id === false || $id <= 0 ||
                    $cantidad === false || $cantidad <= 0 ||
                    !in_array($tipo, ['producto', 'oferta'], true)
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del artículo no válidos']);
                    break;
                }

                $resultado = PedidoDAO::agregarDetalle(
                    $pedidoId,
                    $tipo,
                    $id,
                    $cantidad
                );

                if ($resultado) {
                    echo json_encode([
                        'mensaje' => 'Artículo añadido correctamente'
                    ]);
                } else {
                    http_response_code(500);
                    echo json_encode([
                        'error' => 'No se pudo añadir el artículo'
                    ]);
                }

                break;

            case 'PUT':

                $datos = json_decode(file_get_contents("php://input"), true); 

                if (!isset($datos['id']) || !isset($datos['estado'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Faltan datos del pedido']);
                    break;
                }

                $id = filter_var($datos['id'], FILTER_VALIDATE_INT);
                $estado = $datos['estado'];

                $estadosPermitidos = [
                    'pendiente',
                    'confirmado',
                    'preparando',
                    'enviado',
                    'entregado',
                    'cancelado'
                ];

                if ($id === false || $id <= 0 || !in_array($estado, $estadosPermitidos, true)) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del pedido no válidos']);
                    break;
                }

                $resultado = PedidoDAO::actualizarEstado($id, $estado);

                if ($resultado) {
                    echo json_encode(['mensaje' => 'Estado actualizado correctamente']);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'No se pudo actualizar el estado']);
                }

                break;
            
            case 'DELETE':

                $datos = json_decode(file_get_contents("php://input"), true);

                if (!isset($datos['detalle_id']) || !isset($datos['pedido_id'])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Faltan datos del artículo']);
                    break;
                }

                $detalleId = filter_var($datos['detalle_id'], FILTER_VALIDATE_INT);
                $pedidoId = filter_var($datos['pedido_id'], FILTER_VALIDATE_INT);

                if ($detalleId === false || $detalleId <= 0 ||
                    $pedidoId === false || $pedidoId <= 0) {

                    http_response_code(400);
                    echo json_encode(['error' => 'Identificadores no válidos']);
                    break;
                }

                $resultado = PedidoDAO::eliminarDetalle($detalleId, $pedidoId);

                if ($resultado !== false) {
                    echo json_encode([
                        'mensaje' => 'Artículo eliminado correctamente',
                        'importes' => $resultado
                    ]);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'No se pudo eliminar el artículo']);
                }

                break;


            default:

                http_response_code(405);
                echo json_encode([
                    'error' => 'Método no permitido'
                ]);

                break;
        }

        exit;
    }
}
