<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'auth::login');
$routes->post('/login', 'auth::attemptLogin');
$routes->get('/logout', 'auth::logout');

$routes->get('/logout', 'auth::logout');


$routes->get('/karyawan/index', 'dashboardController::index');
$routes->get('/karyawan/dataKaryawan', 'Karyawan::dataKaryawan');
$routes->get('/karyawan/create', 'Karyawan::create');
$routes->post('/karyawan/simpan', 'Karyawan::simpan');
$routes->get('/karyawan/edit/(:num)', 'Karyawan::edit/$1');
$routes->post('/karyawan/update/(:num)', 'Karyawan::update/$1');
$routes->get('/karyawan/delete/(:num)', 'Karyawan::delete/$1');


