<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/products', 'Product::index');
$routes->get('/products/create', 'Product::create');
$routes->post('/products/store', 'Product::store');
$routes->get('/products/edit/(:num)', 'Product::edit/$1');
$routes->post('/products/update/(:num)', 'Product::update/$1');
$routes->get('/products/delete/(:num)', 'Product::delete/$1');

$routes->get('/users', 'User::index');
$routes->get('/users/create', 'User::create');
$routes->post('/users/store', 'User::store');
$routes->get('/users/edit/(:num)', 'User::edit/$1');
$routes->post('/users/update/(:num)', 'User::update/$1');
$routes->get('/users/delete/(:num)', 'User::delete/$1');

$routes->get('/transactions', 'Transaction::index');
$routes->get('/transactions/create', 'Transaction::create');
$routes->post('/transactions/store', 'Transaction::store');
$routes->get('/transactions/edit/(:num)', 'Transaction::edit/$1');
$routes->post('/transactions/update/(:num)', 'Transaction::update/$1');
$routes->get('/transactions/delete/(:num)', 'Transaction::delete/$1');
