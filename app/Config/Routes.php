<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\Documents;
use App\Controllers\Categories; // Import Categories Controller

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::login'); // Set default route to login page
$routes->match(['get', 'post'], 'login', 'Auth::login');
$routes->get('logout', 'Auth::logout');

// Protected routes (will be filtered later)
$routes->group('/', ['filter' => 'auth'], function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');

    // Document Routes
    $routes->get('documents', 'Documents::index');
    $routes->get('documents/upload', 'Documents::upload');
    $routes->post('documents/upload', 'Documents::upload');
    $routes->get('documents/download/(:num)', 'Documents::download/$1');
    $routes->get('documents/delete/(:num)', 'Documents::delete/$1');
    $routes->post('documents/edit/(:num)', 'Documents::edit/$1');
    $routes->get('documents/view/(:num)', 'Documents::view/$1');

    // Category Routes
    $routes->get('categories', 'Categories::index');
    $routes->get('categories/create', 'Categories::create');
    $routes->post('categories/create', 'Categories::create');
    $routes->get('categories/edit/(:num)', 'Categories::edit/$1');
    $routes->post('categories/edit/(:num)', 'Categories::edit/$1');
    $routes->get('categories/delete/(:num)', 'Categories::delete/$1');

    // User Management Routes
    $routes->get('users', 'Users::index');
    $routes->post('users/create', 'Users::create');
    $routes->post('users/edit/(:num)', 'Users::edit/$1');
    $routes->get('users/delete/(:num)', 'Users::delete/$1');

    // Recycle Bin Routes
    $routes->get('recycle-bin', 'RecycleBin::index');
    $routes->get('recycle-bin/restore/(:num)', 'RecycleBin::restore/$1');
    $routes->get('recycle-bin/delete/(:num)', 'RecycleBin::delete/$1');

    // Audit Log Route
    $routes->get('audit-logs', 'AuditLogs::index');
});
