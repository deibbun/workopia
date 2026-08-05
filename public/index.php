<?php
session_start();
require __DIR__ . '/../vendor/autoload.php';
require "../helpers.php";

use Framework\Router;

// Instantiate the Router class
$router = new Router();

// Get the routes from the routes.php file and register them with the router
$routes = require base_path("routes.php");

// Get the current request URI and method
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Route the request to the appropriate controller based on the registered routes
$router->route($uri);
