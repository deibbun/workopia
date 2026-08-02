<?php

// $router->get('/', 'controllers/home.php');
// $router->get('/listings', 'controllers/listings/index.php');
// $router->get('/listings/details', 'controllers/listings/details.php');
// $router->get('/listings/create', 'controllers/listings/create_listing.php');

$router->get('/', 'HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listings/details', 'ListingController@details');
$router->get('/listings/create', 'ListingController@create');
