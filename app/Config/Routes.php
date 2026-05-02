<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::login');
$routes->get('logout', 'Auth::logout');
$routes->post('test-login', function() {
    dd('POST test received!');
});
$routes->post('orders/store', 'Staff\Orders::store');

// Protected routes
$routes->group('', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    // admin routes
    $routes->group('admin', function($routes) {
        $routes->get('categories', 'Admin\Categories::index');
        $routes->post('categories/store', 'Admin\Categories::store');
        $routes->post('categories/update/(:num)', 'Admin\Categories::update/$1');
        $routes->get('categories/delete/(:num)', 'Admin\Categories::delete/$1');
        
        $routes->get('menu', 'Admin\Menu::index');
        $routes->post('menu/store', 'Admin\Menu::store');
        $routes->post('menu/update/(:num)', 'Admin\Menu::update/$1');
        $routes->get('menu/delete/(:num)', 'Admin\Menu::delete/$1');
        $routes->post('menu/toggle/(:num)', 'Admin\Menu::toggle/$1');
        
        $routes->get('sales', 'Admin\Sales::index');
        $routes->get('sales/data', 'Admin\Sales::data'); // for chart
        $routes->get('users', 'Admin\Users::index');
        $routes->post('users/store', 'Admin\Users::store');
        $routes->get('users/delete/(:num)', 'Admin\Users::delete/$1');
    });
    
    // staff routes (accessible by both admin and staff)
    $routes->group('staff', function($routes) {
        $routes->get('orders', 'Staff\Orders::index');       // new order page
        $routes->get('orders/list', 'Staff\Orders::list');   // order list
        $routes->post('orders/store', 'Staff\Orders::store');
        $routes->put('orders/(:num)/status', 'Staff\Orders::updateStatus/$1');
    });

});
