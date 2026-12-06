
<?php

require_once("models/OfertaDAO.php");

class ofertaController
{
    public function api()
    {
        if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Acceso no autorizado']);
            exit;
        }

        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            http_response_code(405);
            echo json_encode(['error' => 'Método no permitido']);
            exit;
        }

        $ofertas = OfertaDAO::getAllActivas();

        if ($ofertas !== false) {
            echo json_encode($ofertas);
        } else {
            http_response_code(500);
            echo json_encode(['error' => 'No se pudieron obtener las ofertas']);
        }

        exit;
    }
}
