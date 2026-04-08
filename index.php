<?php
declare(strict_types=1);

use App\Container\AppFactory;

spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/src/';
    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) return;

    $relative = str_replace('\\', '/', substr($class, $len));
    $file = $baseDir . $relative . '.php';

    if (file_exists($file)) require $file;
});

$factory = new AppFactory();
[$router, $request] = $factory->create();

$router->dispatch($request);