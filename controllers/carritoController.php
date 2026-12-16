<?php
require_once("models/ProductoDAO.php");
require_once("models/OfertaDAO.php");
require_once("models/PedidoDAO.php");
require_once("models/IngredienteDAO.php");
class carritoController
{  
    public function index()
    {
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $carrito = [];

        foreach ($_SESSION['carrito'] as $clave => $item) {

            if ($item['tipo'] === 'producto') {
                $articulo = ProductoDAO::getById($item['id']);
            } else {
                $articulo = OfertaDAO::getById($item['id']);
            }

            // Si el artículo ya no existe o no está disponible, lo ignoramos.
            if ($articulo === null) {
                continue;
            }

            $carrito[] = [
                'tipo' => $item['tipo'],
                'id' => $item['id'],
                'cantidad' => $item['cantidad'],
                'articulo' => $articulo,
                'clave' => $clave,
                'ingredientes_extra' => $item['ingredientes_extra'] ?? [],
                'ingredientes_quitados' => $item['ingredientes_quitados'] ?? []
            ];
        }

        $view = "views/carrito/index.php";
        include_once("views/main.php");
    }


    public function add()
    {
        // Comprobamos que llegan los datos necesarios.
        if (!isset($_POST['tipo']) || !isset($_POST['id'])) {
            header("Location:?controller=producto");
            exit;
        }

        $tipo = $_POST['tipo'];
        $id = (int) $_POST['id'];

        // Validamos el tipo y el identificador.
        if (!in_array($tipo, ['producto', 'oferta'], true) || $id <= 0) {
            header("Location:?controller=producto");
            exit;
        }

        // Inicializamos el carrito si todavía no existe.
        if (!isset($_SESSION['carrito'])) {
            $_SESSION['carrito'] = [];
        }

        $ingredientesExtra = [];
        $ingredientesQuitados = [];

        if ($tipo === 'producto') {
            $idsExtra = $_POST['ingredientes_extra'] ?? [];
            $idsQuitados = $_POST['ingredientes_quitados'] ?? [];

            foreach (array_unique(array_map('intval', $idsExtra)) as $ingredienteId) { //por cada ingrediente extra seleccionado, comprobamos que exista y esté activo
                if ($ingredienteId <= 0) {
                    continue;
                }

                $ingrediente = IngredienteDAO::getById($ingredienteId);
                if ($ingrediente === null || !(bool) $ingrediente->getActivo()) {
                    continue;
                }

                $ingredientesExtra[] = [
                    'id' => $ingredienteId,
                    'nombre' => $ingrediente->getNombre(),
                    'precio' => (float) $ingrediente->getPrecioExtra()
                ];
            }

            foreach (array_unique(array_map('intval', $idsQuitados)) as $ingredienteId) {
                if ($ingredienteId > 0) {
                    $ingredientesQuitados[] = $ingredienteId;
                }
            }
        }

        // Una clave distinta permite tener el mismo producto con personalizaciones diferentes.
        $personalizacion = [
            'extra' => array_column($ingredientesExtra, 'id'), 
            'quitados' => $ingredientesQuitados
        ];
        $clave = $tipo . '_' . $id . '_' . substr(hash('sha256', json_encode($personalizacion)), 0, 12);

        // Si ya existe uno identico, aumentamos la cantidad sino lo añadimos separadamente.
        if (isset($_SESSION['carrito'][$clave])) {
            $_SESSION['carrito'][$clave]['cantidad']++;
        } else {
            $_SESSION['carrito'][$clave] = [
                'tipo' => $tipo,
                'id' => $id,
                'cantidad' => 1,
                'ingredientes_extra' => $ingredientesExtra,
                'ingredientes_quitados' => $ingredientesQuitados
            ];
        }

        // Volvemos al carrito.
        header("Location:?controller=carrito");
        exit;
    }

    public function update()
    {
        if (
            !isset($_POST['clave']) ||
            !isset($_POST['cantidad']) ||
            !isset($_SESSION['carrito'])
        ) {
            header("Location:?controller=carrito");
            exit;
        }

        $clave = $_POST['clave'];
        $cantidad = (int) $_POST['cantidad'];

        if (!isset($_SESSION['carrito'][$clave])) {
            header("Location:?controller=carrito");
            exit;
        }

        if ($cantidad <= 0) {
            unset($_SESSION['carrito'][$clave]);
        } else {
            $_SESSION['carrito'][$clave]['cantidad'] = $cantidad;
        }

        header("Location:?controller=carrito");
        exit;
    }
    
    public function checkout()
    {
        // Comprobar que el carrito no esté vacío.
        if (empty($_SESSION['carrito'])) {
            header("Location:?controller=carrito");
            exit;
        }

        // Comprobar que el usuario haya iniciado sesión.
        if (!isset($_SESSION['usuario'])) {
            $_SESSION['redirect_after_login'] = "?controller=carrito&action=checkout";

            header("Location:?controller=auth&action=login");
            exit;
        }

        // Recuperar los artículos del carrito.
        $carrito = [];
        $totalCarrito = 0;

        foreach ($_SESSION['carrito'] as $item) {

            if ($item['tipo'] === 'producto') {
                $articulo = ProductoDAO::getById($item['id']);
            } else {
                $articulo = OfertaDAO::getById($item['id']);
            }

            if ($articulo === null) {
                continue;
            }

            $precio = $item['tipo'] === 'producto'
                ? (float) $articulo->getPrecio()
                : (float) $articulo->getValor();

            if ($item['tipo'] === 'producto') {
                foreach ($item['ingredientes_extra'] ?? [] as $extra) {
                    $precio += (float) $extra['precio'];
                }
            }

            $subtotal = $precio * $item['cantidad'];

            $carrito[] = [
                'tipo' => $item['tipo'],
                'id' => $item['id'],
                'cantidad' => $item['cantidad'],
                'articulo' => $articulo,
                'precio' => $precio,
                'subtotal' => $subtotal
            ];

            $totalCarrito += $subtotal;
        }

        if (empty($carrito)) {
            header("Location:?controller=carrito");
            exit;
        }

        $view = "views/carrito/checkout.php";
        include_once("views/main.php");
    }
   
    public function confirmar()
    {
        // Comprobar que la petición sea POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: ?controller=carrito");
            exit;
        }

        // Comprobar que el usuario ha iniciado sesión
        if (!isset($_SESSION['usuario'])) {
            $_SESSION['redirect_after_login'] = "?controller=carrito&action=checkout";
            header("Location: ?controller=auth&action=login");
            exit;
        }

        // Comprobar que el carrito no esté vacío
        if (empty($_SESSION['carrito'])) {
            header("Location: ?controller=carrito");
            exit;
        }

        $articulos = [];
        $subtotal = 0;
        $error = false;

        // Recuperar los artículos del carrito
        foreach ($_SESSION['carrito'] as $item) {

            $tipo = $item['tipo'];
            $id = (int) $item['id'];
            $cantidad = (int) $item['cantidad'];

            if ($cantidad < 1) {
                $error = true;
                break;
            }

            // Recuperar producto u oferta desde la base de datos
            if ($tipo === 'producto') {
                $articulo = ProductoDAO::getById($id);

                if ($articulo === null) {
                    $error = true;
                    break;
                }

                $nombre = $articulo->getNombre();
                $precio = (float) $articulo->getPrecio();

                $nombresExtras = [];
                foreach ($item['ingredientes_extra'] ?? [] as $extra) {
                    $precio += (float) $extra['precio'];
                    $nombresExtras[] = $extra['nombre'];
                }

                if (!empty($nombresExtras)) {
                    $nombre .= ' (+' . implode(', ', $nombresExtras) . ')';
                }

            } elseif ($tipo === 'oferta') {
                $articulo = OfertaDAO::getById($id);

                if ($articulo === null) {
                    $error = true;
                    break;
                }

                $nombre = $articulo->getNombre();
                $precio = (float) $articulo->getValor();

            } else {
                $error = true;
                break;
            }

            $subtotal += $precio * $cantidad;

            $articulos[] = [
                'tipo' => $tipo,
                'id' => $id,
                'nombre' => $nombre,
                'precio' => $precio,
                'cantidad' => $cantidad
            ];
        }

        // Si algún artículo no es válido, no guardar el pedido
        if ($error) {
            $_SESSION['error_pedido'] = "Algún artículo del carrito ya no está disponible.";
            header("Location: ?controller=carrito&action=checkout");
            exit;
        }

        // Las ofertas ya tienen aplicado su descuento
        $descuento = 0;
        $total = $subtotal;

        // Guardar el pedido
        $pedidoId = PedidoDAO::crearPedido(
            (int) $_SESSION['usuario']['id'],
            $subtotal,
            $descuento,
            $total,
            $articulos
        );

        // Comprobar si se ha guardado correctamente
        if ($pedidoId === false) {
            $_SESSION['error_pedido'] = "No se ha podido completar el pedido.";
            header("Location: ?controller=carrito&action=checkout");
            exit;
        }

        // Vaciar el carrito después de guardar el pedido
        $_SESSION['carrito'] = [];

        // Guardar el ID del pedido para la confirmación
        $_SESSION['ultimo_pedido'] = $pedidoId;

        header("Location: ?controller=carrito&action=confirmacion");
        exit;
    }

    public function confirmacion()
    {
        // Comprobar que existe un pedido realizado
        if (!isset($_SESSION['ultimo_pedido'])) {
            header("Location: ?controller=producto");
            exit;
        }

        $view = "views/carrito/confirmacion.php";
        include_once "views/main.php";

        // Eliminar el identificador después de mostrar la confirmación
        unset($_SESSION['ultimo_pedido']);
    }


}
