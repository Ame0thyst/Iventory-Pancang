<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Rute Publik (tidak memerlukan login)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('logout', 'AuthController::logout');

// Rute yang dilindungi filter 'auth' (wajib login)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('/', 'SurveyController::index');
    $routes->get('survey/create', 'SurveyController::create');
    $routes->post('survey/store', 'SurveyController::store');
    $routes->get('survey/(:num)', 'SurveyController::show/$1');
    $routes->get('survey/edit/(:num)', 'SurveyController::edit/$1');
    $routes->post('survey/update/(:num)', 'SurveyController::update/$1');
    $routes->post('survey/delete/(:num)', 'SurveyController::delete/$1');
    $routes->post('survey/verify/(:num)', 'SurveyController::verify/$1');
    $routes->get('survey/download-zip/(:num)', 'SurveyController::downloadZip/$1');

    $routes->get('owners', 'OwnerController::index');
    $routes->get('owner/(:num)', 'OwnerController::show/$1');

    // Rute Manajemen Proyek (QC Only)
    $routes->get('projects', 'ProjectController::index');
    $routes->post('projects/store', 'ProjectController::store');
    $routes->get('projects/(:num)', 'ProjectController::show/$1');
});
