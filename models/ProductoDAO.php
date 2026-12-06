<?php
include_once("config/dataBase.php");
include_once("models/Producto.php");
include_once("models/Burger.php");
include_once("models/Bowl.php");
include_once("models/Wrap.php");
include_once("models/Snack.php");
include_once("models/Bebida.php");

class ProductoDAO
{
    // Método auxiliar para crear el objeto de la clase correspondiente
    private static function crearProducto($producto)
    {
        // Si recibimos un array, lo convertimos en objeto
        if (is_array($producto)) {
            $producto = (object) $producto;
        }
        switch ($producto->categoria_id) { // Según el valor que tenga categoria_id, en el switch se crea un objeto de la clase correspondiente.
            case 1:
                $nuevoProducto = new Burger(
                    $producto->categoria_id,
                    $producto->nombre,
                    $producto->descripcion,
                    $producto->precio,
                    $producto->imagen,
                    $producto->activo
                );
                break;
            case 2:
                $nuevoProducto = new Bowl(
                    $producto->categoria_id,
                    $producto->nombre,
                    $producto->descripcion,
                    $producto->precio,
                    $producto->imagen,
                    $producto->activo
                );
                break;
            case 3:
                $nuevoProducto = new Wrap(
                    $producto->categoria_id,
                    $producto->nombre,
                    $producto->descripcion,
                    $producto->precio,
                    $producto->imagen,
                    $producto->activo
                );
                break;
            case 4:
                $nuevoProducto = new Snack(
                    $producto->categoria_id,
                    $producto->nombre,
                    $producto->descripcion,
                    $producto->precio,
                    $producto->imagen,
                    $producto->activo
                );
                break;
            case 5:
                $nuevoProducto = new Bebida(
                    $producto->categoria_id,
                    $producto->nombre,
                    $producto->descripcion,
                    $producto->precio,
                    $producto->imagen,
                    $producto->activo
                );
                break;
            default:
                return null;
        }
        // Se establece el nombre de la categoría en el objeto creado. 
        // No hace falta repetir esta linea en cada case porque todas las clases heredan de Producto.
        $nuevoProducto->setCategoriaNombre($producto->categoria_nombre);
        $nuevoProducto->setId($producto->id); // Se establece el id del producto en el objeto creado para que no se quede NULL. 
        return $nuevoProducto;
    }

    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id"); // Se hace un INNER JOIN con la tabla categorias para obtener el nombre de la categoría.
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        // Bucle para recorrer los resultados de la consulta y crear objetos de la clase correspondiente según el valor de categoria_id
        while ($producto = $result->fetch_object()) {
            $producto = self::crearProducto($producto); // self hace referencia a la clase actual, en este caso ProductoDAO. Se llama al método estático crearProducto() para crear el objeto de la clase correspondiente según el valor de categoria_id.

            if ($producto !== null) { // Se comprueba que el objeto creado no sea null, es decir, que se haya creado un objeto de la clase correspondiente.
                $productos[] = $producto; // Se añade el objeto creado al array de productos.
            }
            
        }

        $stmt->close();
        $con->close();

        return $productos;
    }
    
    public static function getAllJson(){
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id"); // Se hace un INNER JOIN con la tabla categorias para obtener el nombre de la categoría.
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        // Bucle para recorrer los resultados de la consulta y crear objetos de la clase correspondiente según el valor de categoria_id
        while ($producto = $result->fetch_assoc()) {
            $producto = self::crearProducto($producto); // self hace referencia a la clase actual, en este caso ProductoDAO. Se llama al método estático crearProducto() para crear el objeto de la clase correspondiente según el valor de categoria_id.

            if ($producto !== null) { // Se comprueba que el objeto creado no sea null, es decir, que se haya creado un objeto de la clase correspondiente.
                $productos[] = $producto; // Se añade el objeto creado al array de productos.
            }
            
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();
        
        $stmt = $con->prepare("SELECT p.*, c.nombre AS categoria_nombre FROM productos p INNER JOIN categorias c ON p.categoria_id = c.id WHERE p.id = ?"); // Se hace un INNER JOIN con la tabla categorias para obtener el nombre de la categoría y se filtra por el id del producto.
        $stmt->bind_param("i", $id);    
        $stmt->execute();
        $result = $stmt->get_result();

        $producto = $result->fetch_object();

        if ($producto) { // Se comprueba que se haya encontrado un producto con el id especificado.
            $producto = self::crearProducto($producto); // Sí es así, se llama al método estático crearProducto() para recibir el objeto de la clase correspondiente según el valor de categoria_id.
        }

        $stmt->close();
        $con->close();

        return $producto ?: null;
    }

    public static function store($producto)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare(
            "INSERT INTO productos
            (categoria_id, nombre, descripcion, precio, imagen, activo)
            VALUES (?, ?, ?, ?, ?, ?)"
        );

        $categoria_id = $producto->getCategoriaId();
        $nombre = $producto->getNombre();
        $descripcion = $producto->getDescripcion();
        $precio = $producto->getPrecio();
        $imagen = $producto->getImagen();
        $activo = $producto->getActivo();

        $stmt->bind_param(
            "issdsi",
            $categoria_id,
            $nombre,
            $descripcion,
            $precio,
            $imagen,
            $activo
        );

        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function destroy($id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function update($producto, $id)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare(
            "UPDATE productos
            SET categoria_id = ?, nombre = ?, descripcion = ?,
                precio = ?, imagen = ?, activo = ?
            WHERE id = ?"
        );

        $categoria_id = $producto->getCategoriaId();
        $nombre = $producto->getNombre();
        $descripcion = $producto->getDescripcion();
        $precio = $producto->getPrecio();
        $imagen = $producto->getImagen();
        $activo = $producto->getActivo() ? 1 : 0;

        $stmt->bind_param(
            "issdsii",
            $categoria_id,
            $nombre,
            $descripcion,
            $precio,
            $imagen,
            $activo,
            $id
        );

        $resultado = $stmt->execute();

        $stmt->close();
        $con->close();

        return $resultado;
    }

}
// include_once("config/dataBase.php");
// include_once("models/Camiseta.php");

// class CamisetaDAO
// {
//     public static function getAll()
//     {
//         $con = DataBase::connect();
//         $stmt = $con->prepare("SELECT * FROM camisetas");
//         $stmt->execute();
//         $result = $stmt->get_result();

//         $productos = [];
//         while ($producto = $result->fetch_object("Camiseta")) {
//             $productos[] = $producto;
//         }

//         $stmt->close();
//         $con->close();

//         return $productos;
//     }

//     public static function getById($id)
//     {
//         $con = DataBase::connect();
//         $stmt = $con->prepare("SELECT * FROM camisetas WHERE id = ?");
//         $stmt->bind_param("i", $id);
//         $stmt->execute();
//         $result = $stmt->get_result();

//         $producto = $result->fetch_object("Camiseta");

//         $stmt->close();
//         $con->close();

//         return $producto ?: null;
//     }

//     public static function store($producto)
//     {
//         $con = DataBase::connect();
//         $stmt = $con->prepare("INSERT INTO camisetas (nombre, talla, precio) VALUES (?, ?, ?)");

//         $nombre = $producto->getNombre();
//         $talla = $producto->getTalla();
//         $precio = $producto->getPrecio();

//         $stmt->bind_param("ssd", $nombre, $talla, $precio);
//         $stmt->execute();

//         $stmt->close();
//         $con->close();
//     }

//     public static function destroy($id)
//     {
//         $con = DataBase::connect();
//         $stmt = $con->prepare("DELETE FROM camisetas WHERE id = ?");
//         $stmt->bind_param("i", $id);
//         $stmt->execute();

//         $stmt->close();
//         $con->close();
//     }
// }
