<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/crud', 'Crud::index');
$routes->get('/crud/tambah', 'Crud::tambah');
$routes->get('/crud/edit/(:segment)', 'Crud::edit/$1');
$routes->post('/crud/simpan', 'Crud::simpan');
$routes->post('/crud/update/(:segment)', 'Crud::update/$1');
$routes->get('/crud/hapus/(:segment)', 'Crud::hapus/$1');
