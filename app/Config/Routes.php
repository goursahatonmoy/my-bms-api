<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/welcome', 'Home::index');
//REGISTRATION
$routes->post('/registration', "Registration::newRegistration");
// LOGIN
$routes->post('login', 'Login::index');
//LOG OUT
$routes->get("/logout/(:num)", "Logout::index/$1", ['filter' => 'authFilter']);
//USERS
$routes->get("users/(:num)", "Users::index/$1", ['filter' => 'authFilter']);
//FLOOR
$routes->post('/floor-create', "Floor::createFloor", ['filter' => 'authFilter']);
