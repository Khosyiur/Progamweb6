<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// CRUD tanpa validasi
$routes->get('/crud', 'Crud::index');
$routes->get('/crud/tambah', 'Crud::tambah');
$routes->post('/crud/simpan', 'Crud::simpan');
$routes->get('/crud/edit/(:num)', 'Crud::edit/$1');
$routes->post('/crud/update/(:num)', 'Crud::update/$1');
$routes->get('/crud/delete/(:num)', 'Crud::delete/$1');

// CRUD dengan validasi
$routes->get('/crud-validasi', 'CrudValidasi::index');
$routes->get('/crud-validasi/tambah', 'CrudValidasi::tambah');
$routes->post('/crud-validasi/simpan', 'CrudValidasi::simpan');
$routes->get('/crud-validasi/edit/(:num)', 'CrudValidasi::edit/$1');
$routes->post('/crud-validasi/update/(:num)', 'CrudValidasi::update/$1');
$routes->get('/crud-validasi/delete/(:num)', 'CrudValidasi::delete/$1');
