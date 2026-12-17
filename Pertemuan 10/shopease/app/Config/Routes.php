<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'HomeController::index');
$routes->get('about', 'HomeController::about');
$routes->get('contact', 'HomeController::contact');

$routes->get('catalog', 'ProductController::catalog');
$routes->get('product/(:segment)', 'ProductController::detail/$1');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attempt');
$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::store');
$routes->post('logout', 'AuthController::logout');

$routes->group('cart', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('/', 'CartController::index');
    $routes->post('add', 'CartController::add');
    $routes->post('update/(:num)', 'CartController::update/$1');
    $routes->post('remove/(:num)', 'CartController::remove/$1');
});
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('checkout', 'CheckoutController::index');
    $routes->post('checkout/process', 'CheckoutController::process');

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::detail/$1');
});
$routes->group('', ['filter' => 'auth:customer'], static function ($routes) {
    $routes->get('payment/history', 'PaymentController::history');
    $routes->get('payment/(:num)', 'PaymentController::uploadForm/$1');
    $routes->post('payment/(:num)', 'PaymentController::upload/$1');
    $routes->get('tracking/(:num)', 'ShipmentController::tracking/$1');
});

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('payments', 'AdminPaymentController::index');
    $routes->get('payments/(:num)', 'AdminPaymentController::detail/$1');
    $routes->post('payments/(:num)/verify', 'AdminPaymentController::verify/$1');
    $routes->post('payments/(:num)/reject', 'AdminPaymentController::reject/$1');

    $routes->get('shipments', 'ShipmentController::index');
    $routes->get('shipments/(:num)/edit', 'ShipmentController::edit/$1');
    $routes->post('shipments/(:num)/update', 'ShipmentController::update/$1');

    $routes->get('categories', 'CategoryController::index');
    $routes->get('categories/create', 'CategoryController::create');
    $routes->post('categories/store', 'CategoryController::store');
    $routes->get('categories/edit/(:num)', 'CategoryController::edit/$1');
    $routes->post('categories/update/(:num)', 'CategoryController::update/$1');
    $routes->post('categories/delete/(:num)', 'CategoryController::delete/$1');

    $routes->get('products', 'ProductController::index');
    $routes->get('products/create', 'ProductController::create');
    $routes->post('products/store', 'ProductController::store');
    $routes->get('products/edit/(:num)', 'ProductController::edit/$1');
    $routes->post('products/update/(:num)', 'ProductController::update/$1');
    $routes->post('products/delete/(:num)', 'ProductController::delete/$1');
});





