<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Auth::index');

$routes->get('login', 'Auth::index');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index');

$routes->get('master/(:segment)', 'Master::index/$1');
$routes->get('master/(:segment)/create', 'Master::create/$1');
$routes->post('master/(:segment)/store', 'Master::store/$1');
$routes->get('master/(:segment)/edit/(:num)', 'Master::edit/$1/$2');
$routes->post('master/(:segment)/update/(:num)', 'Master::update/$1/$2');
$routes->post('master/(:segment)/delete/(:num)', 'Master::delete/$1/$2');

$routes->get('orders', 'Orders::index');
$routes->get('orders/create', 'Orders::create');
$routes->post('orders/store', 'Orders::store');
$routes->post('orders/status/(:num)', 'Orders::updateStatus/$1');
$routes->post('orders/payment/(:num)', 'Orders::updatePayment/$1');
