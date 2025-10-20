<?php
require_once __DIR__ . '/../app/init.php';

$route = isset($_GET['route']) ? preg_replace('/[^a-zA-Z0-9_\/]/', '', $_GET['route']) : '';
if ($route === '' || $route === '/') {
    $route = is_logged_in() ? 'dashboard/index' : 'auth/login';
}

[$controllerName, $action] = (function($route) {
    $parts = explode('/', trim($route, '/'));
    $controller = ucfirst($parts[0] ?? 'dashboard') . 'Controller';
    $action = $parts[1] ?? 'index';
    return [$controller, $action];
})($route);

$controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
if (!file_exists($controllerFile)) {
    http_response_code(404);
    echo 'Controlador no encontrado';
    exit;
}
require_once $controllerFile;

$controller = new $controllerName();
if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo 'Acción no encontrada';
    exit;
}

// Execute controller action
$controller->$action();
