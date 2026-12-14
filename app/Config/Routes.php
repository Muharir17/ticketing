<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman depan → dashboard admin (redirect ke login jika belum login)
$routes->get('/', 'Admin\DashboardController::index', ['filter' => 'adminauth']);

// Admin Panel (web, session-based)
$routes->get('admin/login', 'Admin\AuthController::loginForm');
$routes->post('admin/login', 'Admin\AuthController::login', ['filter' => 'csrf']);
$routes->get('admin/logout', 'Admin\AuthController::logout');

$routes->group('admin', ['filter' => ['adminauth', 'csrf'], 'namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes) {
    $routes->get('/', 'DashboardController::index');

    $routes->get('events', 'EventController::index');
    $routes->get('events/create', 'EventController::create');
    $routes->post('events/store', 'EventController::store');
    $routes->get('events/(:num)/edit', 'EventController::edit/$1');
    $routes->post('events/(:num)/update', 'EventController::update/$1');
    $routes->post('events/(:num)/delete', 'EventController::delete/$1');

    $routes->get('orders', 'OrderController::index');
    $routes->get('orders/(:num)', 'OrderController::show/$1');

    $routes->get('tickets', 'TicketController::index');
    $routes->post('tickets/(:num)/reset', 'TicketController::reset/$1');

    $routes->get('users', 'UserController::index');

    $routes->get('uploads/(:segment)', 'UploadController::show/$1');
});

// SmartPass API v1 — sesuai kontrak PRD
$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1'], static function (RouteCollection $routes) {
    // Publik
    $routes->post('login', 'AuthController::login');

    // Terproteksi Bearer token
    $routes->group('', ['filter' => 'auth'], static function (RouteCollection $routes) {
        $routes->post('logout', 'AuthController::logout');
        $routes->get('events', 'EventController::index');
        $routes->post('orders', 'OrderController::store');
        $routes->post('orders/(:num)/pay', 'OrderController::pay/$1');
        $routes->get('my-tickets', 'TicketController::myTickets');
        $routes->post('tickets/validate', 'TicketController::validateTicket');
    });
});
