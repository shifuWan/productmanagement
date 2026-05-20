<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

$routes->group('api', ['filter' => 'auth'], static function (RouteCollection $routes) {
    $routes->get('products', [\App\Controllers\API\Products::class, 'index']);
    $routes->post('products', [\App\Controllers\API\Products::class, 'store']);
    $routes->get('products/(:num)', [\App\Controllers\API\Products::class, 'show/$1']);
    $routes->put('products/(:num)', [\App\Controllers\API\Products::class, 'update/$1']);
    $routes->delete('products/(:num)', [\App\Controllers\API\Products::class, 'delete/$1']);

    $routes->post('order', [\App\Controllers\API\Order::class, 'store']);
});
$routes->post('api/auth/login', [\App\Controllers\API\Authentication::class, 'login']);
