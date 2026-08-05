<?php

$router->get('/', 'HomeController@index');
$router->get('/listings', 'ListingController@index');
$router->get('/listings/create', 'ListingController@create');
$router->get('/listings/edit/{id}', 'ListingController@edit');
$router->get('/listings/details/{id}', 'ListingController@details');
$router->get('/auth/register', 'UserController@create');
$router->get('/auth/login', 'UserController@login');

$router->post('/listings', 'ListingController@store');
$router->post('/auth/register', 'UserController@store');

$router->put('/listings/{id}', 'ListingController@update');

$router->delete('listings/details/{id}', 'ListingController@destroy');
