<?php
require __DIR__ . '/../vendor/autoload.php';
require "../helpers.php";

use Framework\Router;

// spl_autoload_register(function ($class) {
//     $file = base_path("Framework/{$class}.php");
//     if (file_exists($file)) {
//         require $file;
//     }
// });

// Instantiate the Router class
//$router = new Framework\Router();
$router = new Router();

// Get the routes from the routes.php file and register them with the router
$routes = require base_path("routes.php");

// Get the current request URI and method
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

// Route the request to the appropriate controller based on the registered routes
$router->route($uri, $method);
