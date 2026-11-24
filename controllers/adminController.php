<?php

include_once("models/ProductoDAO.php");
include_once("models/producto.php");

class adminController
{
    public function index()
    {
        $view = "views/admin/admin.php";
        include_once "views/main.php";
    }
}
