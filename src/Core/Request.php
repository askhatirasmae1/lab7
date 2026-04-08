<?php
namespace App\Core;

class Request
{
    public function getMethod(){
        return $_SERVER['REQUEST_METHOD'];
    }

    public function getPath(){
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }

    public function all(){
        return $_POST;
    }
}