<?php

namespace App\Core;

use App\Controller\HomeController;
use App\Controller\LoginController;

class Route
{
    public static function rotaUrl(string $uri): void
    {
        switch ($uri) {
            case "/":
                (new HomeController())->index();
                break;

            case "/login":
                (new LoginController())->login();
                break;
                
            default:
                http_response_code(404);
                echo "Pagina não encontrada !";
                break;
        }
    }
}
