<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'WelcomeController::index');

// Only for users who are not logged in; logged-in users are sent to /home.
$routes->get('register', 'RegisterController::index', ['filter' => 'guest']);
$routes->post('register', 'RegisterController::store', ['filter' => 'guest']);
$routes->get('login', 'LoginController::index', ['filter' => 'guest']);
$routes->post('login', 'LoginController::authenticate', ['filter' => 'guest']);
$routes->post('logout', 'LoginController::logout');

$routes->get('home', 'HomeController::index', ['filter' => 'auth']);
$routes->get('profile', 'ProfileController::index', ['filter' => 'auth']);
$routes->get('polls/(:num)', 'HomeController::poll/$1', ['filter' => 'auth']);

// Only for logged-in administrators.
$routes->get('students', 'StudentsController::index', ['filter' => 'admin']);
$routes->post('students/verify', 'StudentsController::verify', ['filter' => 'admin']);