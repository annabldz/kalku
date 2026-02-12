<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/task', 'Todolist::index');
$routes->post('/updatestatus', 'Todolist::updatestatus');
$routes->get('/input', 'Todolist::input');
$routes->post('/inputsave', 'Todolist::inputsave');
$routes->get('/edit/(:num)', 'Todolist::edit/$1');
$routes->post('/editsave', 'Todolist::editsave');
$routes->get('/delete/(:num)', 'Todolist::delete/$1');

$routes->get('/', 'Kalkulator::index');
