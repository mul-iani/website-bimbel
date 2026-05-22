<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/index/about', 'Home::about');

$routes->get('/login', 'Login::index');

$routes->post('/login/process', 'Login::processLogin');
