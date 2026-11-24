<?php

require_once("models/Ingrediente.php");

class IngredienteDAO
{
    public static function getByProductoId($productoId)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT i.* FROM ingredientes i
                               INNER JOIN producto_ingrediente pi ON i.id = pi.ingrediente_id
                               WHERE pi.producto_id = ?
                               AND i.activo = 1"); 
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        $result = $stmt->get_result();

        $ingredientes = [];
        while ($ingrediente = $result->fetch_object("Ingrediente")) { // Fetch each ingredient as an Ingrediente.php object
            $ingredientes[] = $ingrediente;
        }

        $stmt->close();
        $con->close();

        return $ingredientes;
    }

    public static function getDisponiblesByProductoId($productoId){

        $con = DataBase::connect();
        // Consulta que obtiene los ingredientes activos compatibles con la categoría del producto
        // que todavía no están incluidos en él, para poder ofrecerlos como ingredientes adicionales.
        $stmt = $con->prepare( "SELECT i.* 
                                FROM ingredientes i
                                INNER JOIN ingrediente_categoria ic
                                    ON i.id = ic.ingrediente_id
                                INNER JOIN productos p
                                    ON p.categoria_id = ic.categoria_id
                                WHERE p.id = ?
                                AND i.activo = 1
                                AND i.id NOT IN (
                                    SELECT pi.ingrediente_id
                                    FROM producto_ingrediente pi
                                    WHERE pi.producto_id = ?
                                ) "); 
        $stmt->bind_param("ii", $productoId, $productoId);
        $stmt->execute();
        $result = $stmt->get_result();

        $ingredientes = [];
        while ($ingrediente = $result->fetch_object("Ingrediente")) {
            $ingredientes[] = $ingrediente;
        }

        $stmt->close();
        $con->close();

        return $ingredientes;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();
        
        $stmt = $con->prepare("SELECT * FROM ingredientes WHERE id = ?"); // Se filtra por el id del ingrediente y se comprueba que esté activo.
        $stmt->bind_param("i", $id);    
        $stmt->execute();
        $result = $stmt->get_result();

        $ingrediente = $result->fetch_object("Ingrediente"); // Fetch the ingredient as an Ingrediente.php object

        $stmt->close();
        $con->close();

        return $ingrediente;
    }

    public static function getAllJson() {

        $con = DataBase::connect();

        $stmt = $con->prepare("
            SELECT *
            FROM ingredientes
        ");

        $stmt->execute();

        $result = $stmt->get_result();

        $ingredientes = [];

        while ($ingrediente = $result->fetch_assoc()) {
            $ingredientes[] = $ingrediente;
        }

        $stmt->close();
        $con->close();

        return $ingredientes;
    }
}
