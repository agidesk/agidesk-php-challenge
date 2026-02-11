<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Page routes
$routes->get('/', 'PageController::dashboard');
$routes->get('projects/(:num)', 'PageController::projectDetail/$1');
$routes->get('projects/(:num)/tasks/(:num)', 'PageController::taskDetail/$1/$2');

// API routes
$routes->group('api', ['namespace' => 'App\Controllers\Api'], static function ($routes) {
    $routes->resource('projects', [
        'controller' => 'ProjectController',
        'placeholder' => '(:num)',
    ]);

    $routes->get('projects/(:num)/tasks', 'TaskController::index/$1');
    $routes->get('projects/(:num)/tasks/(:num)', 'TaskController::show/$1/$2');
    $routes->post('projects/(:num)/tasks', 'TaskController::create/$1');
    $routes->put('projects/(:num)/tasks/(:num)', 'TaskController::update/$1/$2');
    $routes->delete('projects/(:num)/tasks/(:num)', 'TaskController::delete/$1/$2');
});
