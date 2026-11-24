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

                break;
            case 'DELETE':
                
                break;
            default:
                http_response_code(405);
                echo json_encode(['error' => 'Método no permitido']);
                break;
        }
        exit;
    }
}
