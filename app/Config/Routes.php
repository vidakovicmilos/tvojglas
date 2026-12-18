<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'WelcomeController::index');

$routes->get('register', 'RegisterController::index');
$routes->post('register', 'RegisterController::store');
$routes->get('login', 'LoginController::index');
$routes->post('login', 'LoginController::authenticate');

$routes->get('home', 'HomeController::index', ['filter' => 'auth']);