<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/welcome', 'Home::index');

//NUMBER VERIFICATION
$routes->post('/number-verification', "Registration::numberVerification");

//REGISTRATION
$routes->post('/registration', "Registration::newRegistration");

//LOGIN
$routes->post('login', 'Login::index');

//LOG OUT
$routes->get("/logout/(:num)", "Logout::index/$1", ['filter' => 'authFilter']);

//USERS
$routes->get("users/(:num)", "Users::index/$1", ['filter' => 'authFilter']);

//FLOOR
$routes->post('/floor-create', "Floor::createFloor", ['filter' => 'authFilter']);

//BUILDING
$routes->post('/add-new-building', "Building::createBuilding", ['filter' => 'authFilter']);
## Floor Information - Add new floor
$routes->post('/floor-information/add-floor', "Building::createFloor", ['filter' => 'authFilter']);




