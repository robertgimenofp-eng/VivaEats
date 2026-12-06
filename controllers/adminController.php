<?php

include_once("models/ProductoDAO.php");
include_once("models/producto.php");

class adminController
{
    public function index()
    {
        // Comprobamos que exista una sesión
        if (!isset($_SESSION['usuario'])) {
            header("Location: ?controller=auth&action=login");
            exit;
        }

        // Comprobamos que sea administrador
        if ($_SESSION['usuario']['rol'] !== 'admin') {
            header("Location: ?controller=home");
            exit;
        }

        $view = "views/admin/admin.php";
        include_once("views/main.php");
    }
}