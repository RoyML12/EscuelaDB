<?php
// index.php — Enrutador principal

function base_url(): string {
    $https  = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $https ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $root   = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    return $scheme . '://' . $host . $root;
}

function asset(string $path): string {
    return base_url() . '/Public/' . ltrim($path, '/');
}

function url_action(string $action, string $controller = 'home'): string {
    $base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    $q = http_build_query(['controller' => $controller, 'action' => $action]);
    return $base . '/index.php?' . $q;
}

// Resolver controller y action (soporta ?controller=home&action=index)
$controller = strtolower($_GET['controller'] ?? 'home');
$action     = $_GET['action'] ?? 'index';

// Cargar archivo del controlador
$controllerFile = __DIR__ . '/controllers/' . ucfirst($controller) . 'Controller.php';
if (!file_exists($controllerFile)) {
    die("Error: No se encontró el archivo del controlador <b>{$controllerFile}</b>.");
}
require_once $controllerFile;

// Construir nombre de clase
$controllerName = ucfirst($controller) . 'Controller';
if (!class_exists($controllerName)) {
    die("Error: La clase <b>{$controllerName}</b> no está definida.");
}

// Instanciar y despachar
$controllerObj = new $controllerName();
if (!method_exists($controllerObj, $action)) {
    die("Error: La acción <b>{$action}</b> no existe en el controlador <b>{$controllerName}</b>.");
}
$controllerObj->$action();
