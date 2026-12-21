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
$routes->get('polls/(:num)', 'PollsController::show/$1', ['filter' => 'auth']);
// Any logged-in user may send it; PollsController::vote() allows only verified students.
$routes->post('polls/(:num)/vote', 'PollsController::vote/$1', ['filter' => 'auth']);

// Only for logged-in administrators.
$routes->get('students', 'StudentsController::index', ['filter' => 'admin']);
$routes->post('students/verify', 'StudentsController::verify', ['filter' => 'admin']);
$routes->get('polls/create', 'PollsController::create', ['filter' => 'admin']);
$routes->post('polls', 'PollsController::store', ['filter' => 'admin']);
$routes->post('polls/(:num)/close', 'PollsController::close/$1', ['filter' => 'admin']);
$routes->post('polls/(:num)/delete', 'PollsController::delete/$1', ['filter' => 'admin']);