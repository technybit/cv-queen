<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
//$routes->get('/', 'Home::index');

$routes->get('/', 'Pages::home');
$routes->get('/about', 'Pages::about');
$routes->get('/services', 'Pages::services');
$routes->get('/contact', 'Pages::contact');

$routes->get('cv', 'CvController::index');
$routes->post('cv/generate', 'CvController::generate');


