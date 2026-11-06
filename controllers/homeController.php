<?php

class homeController
{
    public function index()
    {
        $view = "views/layouts/home.php";
        include_once 'views/main.php';
    }
}