
<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::processLogin');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('logout', 'Auth::logout');

// Data Master
$routes->get('data/(:segment)', 'Data::index/$1');
$routes->get('data/(:segment)/create', 'Data::create/$1');
$routes->post('data/(:segment)/store', 'Data::store/$1');
$routes->get('data/(:segment)/edit/(:num)', 'Data::edit/$1/$2');
$routes->post('data/(:segment)/update/(:num)', 'Data::update/$1/$2');
$routes->post('data/(:segment)/delete/(:num)', 'Data::delete/$1/$2');

// Akademik - KRS
$routes->get('akademik/krs', 'Akademik::krs');
$routes->post('akademik/krs/create', 'Akademik::createKrs');
$routes->post('akademik/krs/add', 'Akademik::addCourse');
$routes->post('akademik/krs/remove/(:num)', 'Akademik::removeCourse/$1');

// Akademik - Dosen
$routes->get('akademik/dosen/krs', 'Akademik::lecturerKrs');
$routes->post('akademik/krs/approve/(:num)', 'Akademik::approveKrs/$1');
$routes->get('akademik/nilai', 'Akademik::grades');
$routes->post('akademik/nilai/save/(:num)', 'Akademik::saveGrade/$1');
$routes->get('akademik/daftar-mahasiswa', 'Akademik::students');

// Akademik - Mahasiswa
$routes->get('akademik/mata-kuliah', 'Akademik::courses');
$routes->get('akademik/transkrip', 'Akademik::transcript');
