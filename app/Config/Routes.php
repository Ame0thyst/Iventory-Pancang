<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Rute Publik (tidak memerlukan login)
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::authenticate');
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->post('forgot-password', 'AuthController::requestPasswordReset');
$routes->get('logout', 'AuthController::logout');

// Rute yang dilindungi filter 'auth' (wajib login)
$routes->group('', ['filter' => 'auth'], function ($routes) {
    $routes->get('account/password', 'AuthController::changePassword');
    $routes->post('account/password', 'AuthController::updatePassword');

    $routes->get('/', 'SurveyController::index');
    $routes->get('survey/create', 'SurveyController::create');
    $routes->get('survey/create/lapangan', 'SurveyController::createLapangan');
    $routes->get('survey/create/pancang', 'SurveyController::createPancang');
    $routes->get('survey/create/leica', 'SurveyController::createLeica');
    $routes->post('survey/store', 'SurveyController::store', ['filter' => 'throttle:10,60']);
    $routes->post('survey/store/pancang', 'SurveyController::storePancang', ['filter' => 'throttle:10,60']);
    $routes->post('survey/store/leica', 'SurveyController::storeLeica', ['filter' => 'throttle:10,60']);
    $routes->get('survey/(:num)', 'SurveyController::show/$1');
    $routes->get('survey/edit/(:num)', 'SurveyController::edit/$1');
    $routes->post('survey/update/(:num)', 'SurveyController::update/$1', ['filter' => 'throttle:10,60']);
    $routes->post('survey/delete/(:num)', 'SurveyController::delete/$1');
    $routes->post('survey/verify/(:num)', 'SurveyController::verify/$1');
    $routes->get('survey/download-zip/(:num)', 'SurveyController::downloadZip/$1');

    $routes->get('owners', 'OwnerController::index');
    $routes->get('owner/(:num)', 'OwnerController::show/$1');
    $routes->post('owners/update/(:num)', 'OwnerController::update/$1');
    $routes->post('owners/delete/(:num)', 'OwnerController::delete/$1');

    // Rute Manajemen Proyek (QC Only)
    $routes->get('projects', 'ProjectController::index');
    $routes->post('projects/store', 'ProjectController::store');
    $routes->get('projects/(:num)', 'ProjectController::show/$1');
    $routes->post('projects/update/(:num)', 'ProjectController::update/$1');
    $routes->post('projects/delete/(:num)', 'ProjectController::delete/$1');

    // Rute Overview Proyek (QC Only)
    $routes->get('overview', 'ProjectController::overview');
    $routes->get('overview/(:num)', 'ProjectController::overviewDetail/$1');
    $routes->get('overview/download-all/(:num)', 'ProjectController::downloadAllProjectFiles/$1');

    // Rute Supervisor (Supervisor Only)
    $routes->get('supervisor/dashboard', 'SupervisorController::index');
    $routes->post('supervisor/users/store', 'SupervisorController::storeUser');
    $routes->post('supervisor/users/reset-password', 'SupervisorController::resetUserPassword');
    $routes->post('supervisor/users/update/(:num)', 'SupervisorController::updateUser/$1');
});
