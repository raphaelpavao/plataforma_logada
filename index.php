<?php
session_start();
require __DIR__ . '/app/Config/database.php';
require __DIR__ . '/app/Core/Model.php';
require __DIR__ . '/app/Core/Controller.php';
require __DIR__ . '/app/Core/Router.php';
require __DIR__ . '/app/Controllers/AuthController.php';
require __DIR__ . '/app/Controllers/DashboardController.php';

spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/app/Models/' . $class . '.php',
        __DIR__ . '/app/Core/' . $class . '.php',
        __DIR__ . '/app/Controllers/' . $class . '.php',
    ];

    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$router = new Router();
$router->route();
