
<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('book', 'BookController::index');
$routes->get('add-Book','BookController::createB');
$routes->post('save','BookController::store');
