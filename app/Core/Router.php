<?php
class Router
{
    public function route()
    {
        $p = $_GET['p'] ?? 'dashboard/index';
        $parts = explode('/', $p);
        $controller = $parts[0] ?: 'dashboard';
        $action = $parts[1] ?? 'index';

        $controllerClass = ucfirst($controller) . 'Controller';
        $controllerFile = __DIR__ . '/../Controllers/' . $controllerClass . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            echo "Controller not found";
            exit;
        }

        require_once $controllerFile;
        $c = new $controllerClass();
        if (!method_exists($c, $action)) {
            http_response_code(404);
            echo "Action not found";
            exit;
        }

        $c->{$action}();
    }
}
