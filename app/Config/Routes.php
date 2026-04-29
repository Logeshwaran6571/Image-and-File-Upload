<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'AuthController::login');
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::processLogin');
$routes->get('/logout', 'AuthController::logout');

$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('/', 'StudentController::index');
    $routes->post('upload', 'StudentController::upload');
});

$routes->group('faculty', ['filter' => 'auth:faculty'], function($routes) {
    $routes->get('/', 'FacultyController::index');
    $routes->get('preview/(:segment)', 'FacultyController::preview/$1');
    $routes->get('downloadPdf/(:segment)', 'FacultyController::downloadPdf/$1');
    $routes->post('saveMarks', 'FacultyController::saveMarks');
    $routes->get('prepareMarksheet', 'FacultyController::prepareMarksheet');
    $routes->get('reportCard/(:num)', 'FacultyController::reportCard/$1');
    $routes->post('uploadMarksheet', 'FacultyController::uploadMarksheet');
});
