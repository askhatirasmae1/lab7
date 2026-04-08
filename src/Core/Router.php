<?php
namespace App\Core;

class Router
{
    private $routes = ['GET'=>[], 'POST'=>[]];

    public function get($pattern, $handler){
        $this->routes['GET'][] = [$pattern,$handler];
    }

    public function post($pattern, $handler){
        $this->routes['POST'][] = [$pattern,$handler];
    }

    public function dispatch($request){
        $method = $request->getMethod();
        $path = $request->getPath();

        foreach($this->routes[$method] as $route){
            if($route[0] === $path){
                call_user_func($route[1], $request);
                return;
            }
        }

        echo "404 Not Found";
    }
}