<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Art::index');
$routes->get('art', 'Art::index');
$routes->get('art/create', 'Art::create');
$routes->post('art/save', 'Art::save');
$routes->get('art/edit/(:num)', 'Art::edit/$1');
$routes->post('art/update/(:num)', 'Art::update/$1');
$routes->get('art/delete/(:num)', 'Art::delete/$1');
$routes->get('art/deleteAll', 'Art::deleteAll');

