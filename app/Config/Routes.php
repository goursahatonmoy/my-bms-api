<?php

use CodeIgniter\Router\RouteCollection;


$routes->group('', ['filter' => 'cors'], static function (RouteCollection $routes): void {
    $routes->resource('login');

    $routes->options('product', static function () {
        // Implement processing for normal non-preflight OPTIONS requests,
        // if necessary.
        $response = response();
        $response->setStatusCode(204);
        $response->setHeader('Allow:', 'OPTIONS, GET, POST, PUT, PATCH, DELETE');

        return $response;
    });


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
$routes->get("logout/(:num)", "Logout::index/$1", ['filter' => 'authFilter']);

//USERS
$routes->get("users/(:num)", "Users::index/$1", ['filter' => 'authFilter']);

//FLOOR
$routes->post('floor-create', "Floor::createFloor", ['filter' => 'authFilter']);

//BUILDING
$routes->post('add-new-building', "Building::createBuilding", ['filter' => 'authFilter']);

//Floor Information
$routes->post('floor-information/add-floor', "Building::createFloor", ['filter' => 'authFilter']);//new floor
$routes->get('floor-information/floor-list', "Building::getAllFloors", ['filter' => 'authFilter']);//get all floor

//Units Information
$routes->post('unit-information/add-unit', "Building::createUnits", ['filter' => 'authFilter']);//new units
$routes->get('unit-information/get-all-units', "Building::getAllUnits", ['filter' => 'authFilter']);//get all units

//owner-information/add-owner
$routes->post('owner-information/add-owner', "Owner::addOwner", ['filter' => 'authFilter']);

//tenant-information/add-tenant
$routes->post('tenant-information/add-tenant', "Tenant::addTenant", ['filter' => 'authFilter']);

// employee-information/add-employee
$routes->post('employee-information/add-employee', "BuildingEmployee::addEmployee", ['filter' => 'authFilter']);

});





