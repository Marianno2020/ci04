<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->get('/personne', 'Personne::index');
$routes->get('/personne/create', 'Personne::create');
$routes->post('/personne/store', 'Personne::store');
$routes->get('/personne/edit/(:num)', 'Personne::edit/$1');
$routes->post('/personne/update/(:num)', 'Personne::update/$1');
$routes->get('/personne/delete/(:num)', 'Personne::delete/$1');
