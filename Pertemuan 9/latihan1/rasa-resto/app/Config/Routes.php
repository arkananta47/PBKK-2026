<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);

$routes->group('menu', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Menu::index');
    $routes->get('create', 'Menu::create');
    $routes->post('store', 'Menu::store');
    $routes->get('edit/(:num)', 'Menu::edit/$1');
    $routes->post('update/(:num)', 'Menu::update/$1');
    $routes->post('delete/(:num)', 'Menu::delete/$1');
});