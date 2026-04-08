<?php
namespace App\Container;

use App\Core\Router;
use App\Core\Request;
use App\Controller\EtudiantController;

class AppFactory
{
    public function create()
    {
        $router = new Router();
        $request = new Request();

        $controller = new EtudiantController();

        $router->get('/', function () {
            header('Location: /etudiants');
            exit;
        });

        $router->get('/etudiants', [$controller,'index']);
        $router->get('/etudiants/create', [$controller,'create']);
        $router->post('/etudiants/store', [$controller,'store']);

        return [$router,$request];
    }
}