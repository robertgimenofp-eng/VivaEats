<?php

include_once("models/ProductoDAO.php");
include_once("models/Burger.php");
include_once("models/Bowl.php");
include_once("models/Wrap.php");
include_once("models/Snack.php");
include_once("models/Bebida.php");
include_once("models/producto.php");
include_once("models/IngredienteDAO.php");  

class productoController
{
    // private const TALLAS_VALIDAS = ['XXL', 'XL', 'L', 'M', 'S'];

    public function index()
    {
        $productos = ProductoDAO::getAll();
        $view = "views/productos/listado.php";
        include_once 'views/main.php';
    }

    public function create()
    {
        $view = "views/productos/create.php";
        include_once 'views/main.php';
    }

    // public function store()
    // {
    //     $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    //     $talla = isset($_POST['talla']) ? $_POST['talla'] : '';
    //     $precio = isset($_POST['precio']) ? $_POST['precio'] : '';

    //     if ($nombre === '' || !in_array($talla, self::TALLAS_VALIDAS, true) || !is_numeric($precio) || $precio < 0) {
    //         header('Location:?controller=producto&action=create');
    //         exit;
    //     }

    //     $producto = new Camiseta($nombre, $talla, (float) $precio);
    //     CamisetaDAO::store($producto);

    //     header('Location:?controller=producto');
    //     exit;
    // }

    public function destroy()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        ProductoDAO::destroy((int) $_GET['id']);
        header('Location:?controller=producto');
        exit;
    }

    public function show()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        $producto = ProductoDAO::getById((int) $_GET['id']);
        
        if ($producto === null) {
            header('Location:?controller=producto');
            exit;
        }

        $view = "views/productos/show.php";
        include_once 'views/main.php';
    }

    public function showIngredientes()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        $id = (int) $_GET['id'];

        $producto = ProductoDAO::getById($id);

        if ($producto === null) {
            header('Location:?controller=producto');
            exit;
        }

        // Obtener los ingredientes que ya lleva el producto.
        $ingredientesActuales = IngredienteDAO::getByProductoId($id);

        // Obtener los ingredientes compatibles que todavía no lleva.
        $ingredientesDisponibles = IngredienteDAO::getDisponiblesByProductoId($id);

        $view = "views/productos/showIngredientes.php";
        include_once 'views/main.php';
    }
    

    public function api()
    {
        $metodo = $_SERVER['REQUEST_METHOD'];
        switch ($metodo) {
            case 'GET':
                $productos = ProductoDAO::getAllJson();
                echo json_encode($productos);
                break;
            
            case 'POST':
                $datos = json_decode(file_get_contents("php://input"), true); // Decodificar el JSON recibido en un array asociativo

                if (
                    !isset(
                        $datos['nombre'],
                        $datos['descripcion'],
                        $datos['precio'],
                        $datos['categoria_id'],
                        $datos['imagen']
                    )
                    || trim($datos['nombre']) === ''
                    || trim($datos['descripcion']) === ''
                    || !is_numeric($datos['precio'])
                    || $datos['precio'] < 0
                    || !in_array((int)$datos['categoria_id'], [1, 2, 3, 4, 5], true)
                    || trim($datos['imagen']) === ''
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del producto no válidos']);
                    break;
                }

                switch ((int)$datos['categoria_id']) {
                    case 1:
                        $producto = new Burger(
                            (int)$datos['categoria_id'],
                            trim($datos['nombre']),
                            trim($datos['descripcion']),
                            (float)$datos['precio'],
                            trim($datos['imagen']),
                            true
                        );
                        break;

                    case 2:
                        $producto = new Bowl(
                            (int)$datos['categoria_id'],
                            trim($datos['nombre']),
                            trim($datos['descripcion']),
                            (float)$datos['precio'],
                            trim($datos['imagen']),
                            true
                        );
                        break;

                    case 3:
                        $producto = new Wrap(
                            (int)$datos['categoria_id'],
                            trim($datos['nombre']),
                            trim($datos['descripcion']),
                            (float)$datos['precio'],
                            trim($datos['imagen']),
                            true
                        );
                        break;

                    case 4:
                        $producto = new Snack(
                            (int)$datos['categoria_id'],
                            trim($datos['nombre']),
                            trim($datos['descripcion']),
                            (float)$datos['precio'],
                            trim($datos['imagen']),
                            true
                        );
                        break;

                    case 5:
                        $producto = new Bebida(
                            (int)$datos['categoria_id'],
                            trim($datos['nombre']),
                            trim($datos['descripcion']),
                            (float)$datos['precio'],
                            trim($datos['imagen']),
                            true
                        );
                        break;
                }

                ProductoDAO::store($producto);

                http_response_code(201);
                echo json_encode(['mensaje' => 'Producto creado correctamente']);
                break;
            case 'PUT':
                $datos = json_decode(file_get_contents("php://input"), true); // Decodificar el JSON recibido en un array asociativo

                if (
                    !isset(
                        $datos['id'],
                        $datos['nombre'],
                        $datos['descripcion'],
                        $datos['precio'],
                        $datos['categoria_id'],
                        $datos['imagen']
                    )
                    || !filter_var($datos['id'], FILTER_VALIDATE_INT)
                    || $datos['id'] <= 0
                    || trim($datos['nombre']) === ''
                    || trim($datos['descripcion']) === ''
                    || !is_numeric($datos['precio'])
                    || $datos['precio'] < 0
                    || !in_array((int)$datos['categoria_id'], [1, 2, 3, 4, 5], true)
                    || trim($datos['imagen']) === ''
                ) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Datos del producto no válidos']);
                    break;
                }

                $categoria_id = (int)$datos['categoria_id'];

                switch ($categoria_id) {
                    case 1:
                        $producto = new Burger($categoria_id, trim($datos['nombre']), trim($datos['descripcion']), (float)$datos['precio'], trim($datos['imagen']), true);
                        break;

                    case 2:
                        $producto = new Bowl($categoria_id, trim($datos['nombre']), trim($datos['descripcion']), (float)$datos['precio'], trim($datos['imagen']), true);
                        break;

                    case 3:
                        $producto = new Wrap($categoria_id, trim($datos['nombre']), trim($datos['descripcion']), (float)$datos['precio'], trim($datos['imagen']), true);
                        break;

                    case 4:
                        $producto = new Snack($categoria_id, trim($datos['nombre']), trim($datos['descripcion']), (float)$datos['precio'], trim($datos['imagen']), true);
                        break;

                    case 5:
                        $producto = new Bebida($categoria_id, trim($datos['nombre']), trim($datos['descripcion']), (float)$datos['precio'], trim($datos['imagen']), true);
                        break;
                }

                $resultado = ProductoDAO::update($producto, (int)$datos['id']);

                if ($resultado) {
                    echo json_encode(['mensaje' => 'Producto actualizado correctamente']);
                } else {
                    http_response_code(500);
                    echo json_encode(['error' => 'No se pudo actualizar el producto']);
                }

                break;

            case 'DELETE':
                $datos = json_decode(file_get_contents("php://input"), true);

                if (!isset($datos['id']) || !filter_var($datos['id'], FILTER_VALIDATE_INT) || $datos['id'] <= 0) {
                    http_response_code(400);
                    echo json_encode(['error' => 'ID de producto no válido']);
                    break;
                }

                ProductoDAO::destroy($datos['id']);

                echo json_encode(['mensaje' => 'Producto eliminado correctamente']);
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
                break;
        }
        exit;
    }
}
