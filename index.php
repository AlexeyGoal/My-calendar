<?php


session_start();
header('Content-Type: text/html; charset=utf-8');


require_once './config.php';
require_once './task.php';
require_once './controller.php';

$requestUri = $_SERVER['REQUEST_URI'];
$requestUri = strtok($requestUri, '?');

$routes = [
    '/' => ['action' => 'index'],
    '/task/create' => ['action' => 'create'],
    '/task/edit' => ['action' => 'edit'],
    '/task/complete' => ['action' => 'complete'],
    '/task/delete' => ['action' => 'delete'],
    '/task/view' => ['action' => 'view'],
    '/task/filter' => ['action' => 'filter'],
];


$route = $routes[$requestUri] ?? null;
$params = [];

if (!$route && preg_match('/\/task\/(edit|complete|delete|view)\/(\d+)/', $requestUri, $matches)) {
    $route = ['action' => $matches[1]];
    $params = ['id' => $matches[2]];
}

if ($route) {
    $action = $route['action'];
    $controller = new TaskController($action, $params);
    echo $controller->run();
} else {
    http_response_code(404);
    echo "<h1>404 - Страница не найдена</h1>";
}