<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('welcome', 'Home::index');

//NUMBER VERIFICATION
$routes->post('number-verification', "Registration::numberVerification");

//REGISTRATION
$routes->post('registration', "Registration::newRegistration");

//LOGIN
$routes->post('login', 'Login::index');
$routes->get("login-user-info", "Login::userInfo", ['filter' => 'authFilter']);
$routes->get("login-user/bulding-info", "Login::buildingInfo", ['filter' => 'authFilter']);

//LOG OUT
$routes->get("logout/(:num)", "Logout::index/$1", ['filter' => 'authFilter']);

//USERS
$routes->get("users/(:num)", "Users::index/$1", ['filter' => 'authFilter']);

//FLOOR
$routes->post('floor-create', "Floor::createFloor", ['filter' => 'authFilter']);

//BUILDING
$routes->post('add-new-building', "Building::createBuilding", ['filter' => 'authFilter']);
$routes->get('all-buildings-list', "Building::allBuildingList", ['filter' => 'authFilter']);

$routes->post('rent-collection/add-rent', "Building::addRent", ['filter' => 'authFilter']);
$routes->get('rent-collection/renter_list', "Building::renterList", ['filter' => 'authFilter']);
$routes->post('maintenance-cost/add-maintenance-cost', "Building::maintenanceCost", ['filter' => 'authFilter']);
$routes->post('building-management-committee/add-member', "Building::ManagementMemberAdd", ['filter' => 'authFilter']);
$routes->post('building-bill-deposit/add-deposit', "Building::AddDepositBuilding", ['filter' => 'authFilter']);


//Floor Information
$routes->post('floor-information/add-floor', "Building::createFloor", ['filter' => 'authFilter']);//new floor
$routes->get('floor-information/floor-list', "Building::getAllFloors", ['filter' => 'authFilter']);//get all floor

//Units Information
$routes->post('unit-information/add-unit', "Building::createUnits", ['filter' => 'authFilter']);//new units
$routes->get('unit-information/get-all-units', "Building::getAllUnits", ['filter' => 'authFilter']);//get all units
$routes->post('units-fund/add-fund', "Building::AddUnitFund", ['filter' => 'authFilter']);//new units
$routes->post('unit-complain/add-complain', "Building::AddUnitComplain", ['filter' => 'authFilter']);
$routes->post('visitor/add-visitor', "Building::AddUnitVistor", ['filter' => 'authFilter']);


//owner-information/add-owner
$routes->post('owner-information/add-owner', "Owner::addOwner", ['filter' => 'authFilter']);
$routes->post('owner-utility/add-owner-utility', "Owner::ownerUtility", ['filter' => 'authFilter']);
$routes->get('owner-information/owners-list', "Owner::allOwnerList", ['filter' => 'authFilter']);

//tenant-information/add-tenant
$routes->post('tenant-information/add-tenant', "Tenant::addTenant", ['filter' => 'authFilter']);

// employee-information/add-employee
$routes->post('employee-information/add-employee', "BuildingEmployee::addEmployee", ['filter' => 'authFilter']);
$routes->get("get-all-employee", "BuildingEmployee::buildingAllEmployee", ['filter' => 'authFilter']);
$routes->post('employee-information/salary-entry', "BuildingEmployee::employeeSalaryEntry", ['filter' => 'authFilter']);

//others route
$routes->post('meeting/add-meeting', "OthersController::addMeeting", ['filter' => 'authFilter']);
$routes->post('tenant-notice/add-notice-board', "OthersController::AddTenantNotice", ['filter' => 'authFilter']);
$routes->post('notice-board/add-employee-notice', "OthersController::AddEmployeeNotice", ['filter' => 'authFilter']);
$routes->post('notice-board/add-owner-notice', "OthersController::AddOwnerNotice", ['filter' => 'authFilter']);
$routes->post('settings/admin-setup', "OthersController::AddBuildingAdmin", ['filter' => 'authFilter']);
$routes->post('settings/bill-type-add', "OthersController::AddBillType", ['filter' => 'authFilter']);
$routes->get('billType-list-all', "OthersController::allBillType", ['filter' => 'authFilter']);

$routes->post('settings/utility-bill', "OthersController::AddUtilityBill", ['filter' => 'authFilter']);
$routes->get('utility-bills', "OthersController::allUtilityBill", ['filter' => 'authFilter']);

$routes->post('settings/management-member-type', "OthersController::AddMemberType", ['filter' => 'authFilter']);
$routes->get('management-member-type-all', "OthersController::allMemberType", ['filter' => 'authFilter']);//get all floor

$routes->post('settings/email', "OthersController::EmailSetup", ['filter' => 'authFilter']);
$routes->post('settings/sms', "OthersController::SmsSetup", ['filter' => 'authFilter']);

//dashboard
$routes->get('dashboard',"Dashboard::index",['filter' => 'authFilter']);
$routes->get("dashboard/monthly-deposit-graph","Dashboard::getMonthlyDeposit",['filter' => 'authFilter']);




