
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'BookController::index');
$routes->get('/book', 'BookController::index');
$routes->get('/add-Book','BookController::createB');
$routes->post('/save','BookController::store');
$routes->get('/books/edit/(:num)', 'BookController::edit/$1');
$routes->post('/books/update/(:num)', 'BookController::update/$1');
$routes->post('/books/delete/(:num)', 'BookController::delete/$1');