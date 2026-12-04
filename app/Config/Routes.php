<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */
$routes->get('/', 'Events::home');
$routes->get('events', 'Events::index');
$routes->get('events/(:segment)', 'Events::detail/$1');
$routes->group('', ['filter'=>'guest'], static function($r){
    $r->get('login','Auth::form/login');
    $r->post('auth/login','Auth::login');
    $r->get('register','Auth::form/register');
    $r->post('auth/register','Auth::register');
    $r->get('forgot','Auth::form/forgot');
    $r->post('forgot','Auth::forgot');
    $r->get('reset/(:segment)','Auth::resetForm/$1');
    $r->post('reset/(:segment)','Auth::reset/$1');
});
$routes->group('', ['filter'=>'role:admin,organizer,officer,customer'], static function($r){
    $r->post('logout','Auth::logout');
    $r->get('profile','Auth::profile');
    $r->post('profile','Auth::saveProfile');
    $r->post('profile/password','Auth::password');
});
$routes->group('customer', ['filter'=>'role:customer'], static function($r){
    $r->get('dashboard','Customer::dashboard');
    $r->get('bookings','Customer::dashboard');
    $r->get('checkout','Customer::checkout');
    $r->post('bookings','Customer::store');
    $r->get('bookings/(:segment)','Customer::show/$1');
    $r->post('bookings/(:segment)/cancel','Customer::cancel/$1');
    $r->post('bookings/(:segment)/payment','Customer::payment/$1');
    $r->get('bookings/(:segment)/receipt','Customer::receipt/$1');
    $r->get('pay/(:segment)','Customer::gateway/$1');
    $r->post('pay/(:segment)/simulate','Customer::simulate/$1');
    $r->get('tickets','Customer::tickets');
    $r->get('tickets/(:segment)','Customer::ticketShow/$1');
    $r->get('tickets/(:segment)/pdf','Customer::pdf/$1');
});
$routes->group('manage',['filter'=>'role:admin,organizer,officer'],static function($r){
    $r->get('/','Manage\\Dashboard::index');
});
$routes->post('webhooks/payment','Webhook::payment');

$routes->group('manage',['filter'=>'role:admin,organizer'],static function($r){
    $r->get('events','Manage\Inventory::index');
    $r->get('events/new','Manage\Inventory::form');
    $r->get('events/(:num)/edit','Manage\Inventory::form/$1');
    $r->post('events','Manage\Inventory::save');
    $r->post('events/(:num)','Manage\Inventory::save/$1');
    $r->post('events/(:num)/archive','Manage\Inventory::archive/$1');
    $r->get('events/(:num)/tickets','Manage\Inventory::tickets/$1');
    $r->post('events/(:num)/tickets','Manage\Inventory::saveTier/$1');
    $r->post('events/(:num)/tickets/(:num)','Manage\Inventory::saveTier/$1/$2');
    $r->post('events/(:num)/tickets/(:num)/remove','Manage\Inventory::removeTier/$1/$2');
});
$routes->group('manage',['filter'=>'role:admin'],static function($r){
    $r->get('categories','Manage\Inventory::categories');
    $r->post('categories','Manage\Inventory::saveCategory');
    $r->post('categories/(:num)','Manage\Inventory::saveCategory/$1');
    $r->post('categories/(:num)/delete','Manage\Inventory::deleteCategory/$1');
});
$routes->group('manage',['filter'=>'role:admin,organizer'],static function($r){
    $r->get('bookings','Manage\Transactions::index');
    $r->get('bookings/(:num)','Manage\Transactions::show/$1');
    $r->get('payments','Manage\Transactions::payments');
    $r->post('payments/(:num)/verify','Manage\Transactions::verify/$1');
});
$routes->group('manage',['filter'=>'role:admin'],static function($r){
    $r->get('users','Manage\Accounts::index');
    $r->post('users','Manage\Accounts::save');
    $r->post('users/(:num)','Manage\Accounts::save/$1');
    $r->get('assignments','Manage\Accounts::assignments');
    $r->post('assignments','Manage\Accounts::assign');
    $r->post('assignments/(:num)/remove','Manage\Accounts::unassign/$1');
    $r->get('payment-logs','Manage\Transactions::logs');
    $r->get('settings','Manage\Accounts::settingsPage');
    $r->post('settings','Manage\Accounts::saveSettings');
    $r->get('activity','Manage\Accounts::activity');
});
$routes->group('manage',['filter'=>'role:admin,organizer,officer'],static function($r){
    $r->get('checkin','Manage\Checkin::index');
    $r->get('checkin/(:num)','Manage\Checkin::gate/$1');
    $r->post('checkin/(:num)','Manage\Checkin::scan/$1');
});
$routes->group('manage',['filter'=>'role:admin,organizer'],static function($r){
    $r->get('reports','Manage\Reports::index');
    $r->get('reports/pdf','Manage\Reports::pdf');
    $r->get('reports/xlsx','Manage\Reports::xlsx');
});
