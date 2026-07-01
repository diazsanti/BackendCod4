<?php

use App\Entity\Category\Category;
use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// 🚀 GRUPO PRODUCTS (Corregido service('response'))
$routes->group('products', ['filter'=> 'cors'] , function($routes) {
    $routes->options('(:any)', function() {
        return service('response')->setStatusCode(200);
    });
    $routes->options('/', function() {
        return service('response')->setStatusCode(200);
    });
    $routes->post('/', 'Product\ProductPostController::create');
    $routes->get('(:num)', 'Product\ProductGetController::find/$1');
    $routes->get('/', 'Product\ProductsGetController::search');
    $routes->put('(:num)', 'Product\ProductPutController::put/$1');
    $routes->delete('(:num)', 'Product\ProductDeleteController::do/$1');
});

// 🚀 GRUPO USERS (Corregido + Ruta de Login integrada con CORS)
$routes->group('users', ['filter'=>'cors'], function($routes) {
    $routes->options('(:any)', function() {
        return service('response')->setStatusCode(200);
    });
    $routes->options('/', function() {
        return service('response')->setStatusCode(200);
    });
    
    // 🔗 Ahora tu endpoint queda en: POST http://localhost:8087/users/login
    $routes->post('login', 'User\UserLoginController::login');
    
    $routes->get('/', 'User\UsersGetController::search');
    $routes->get('(:num)', 'User\UserGetController::find/$1');
    $routes->post('/', 'User\UserPostController::create');
    $routes->put('(:num)', 'User\UserPutController::put/$1');
    $routes->delete('(:num)', 'User\UserDeleteController::do/$1');
});

// 🚀 GRUPO CATEGORIES (Corregido service('response'))
$routes->group('categories', ['filter'=>'cors'], function($routes) {
    $routes->options('(:any)', function() {
        return service('response')->setStatusCode(200);
    });
    $routes->options('/', function() {
        return service('response')->setStatusCode(200);
    });

    $routes->post('/', 'Category\CategoryPostController::create');
    $routes->get('(:num)', 'Category\CategoryGetController::find/$1');
    $routes->get('/', 'Category\CategoriesGetController::search');
    $routes->put('(:num)', 'Category\CategoryPutController::put/$1');
    $routes->delete('(:num)','Category\CategoryDeleteController::do/$1');
});

// 🚀 ENDPOINTS DE CARRITO
$routes->post('cart/add', 'Cart\CartController::add');
$routes->get('cart/(:num)', 'Cart\CartController::show/$1');
$routes->post('cart/remove', 'Cart\CartController::remove');
$routes->post('cart/delete', 'Cart\CartController::deleteItem');

$routes->options('cart/add', function() { return service('response')->setStatusCode(200); });
$routes->options('cart/remove', function() { return service('response')->setStatusCode(200); });
$routes->options('cart/delete', function() { return service('response')->setStatusCode(200); }); // 👈 NUEVA RUTA CORS

$routes->options('orders', function() { 
    return service('response')->setStatusCode(200); 
});
$routes->options('orders/user/(:num)', function() { 
    return service('response')->setStatusCode(200); 
});

$routes->options('orders/detail/(:num)', function() { 
    return service('response')->setStatusCode(200); 
});

$routes->options('admin/orders/update-status', function() { 
    return service('response')->setStatusCode(200);
});

$routes->post('orders', 'Order\OrderPostController::create');
$routes->get('orders/user/(:num)', 'Order\OrderGetController::listByUser/$1');
$routes->get('orders/detail/(:num)', '\App\Controllers\Order\OrderDetailGetController::show/$1');
$routes->get('admin/orders', 'Order\OrderAdminController::index');
$routes->put('admin/orders/update-status', 'Order\OrderAdminController::updateStatus');

$routes->options('admin/metrics', function() { 
    return service('response')->setStatusCode(200); 
});
$routes->get('admin/metrics', 'Metrics\MetricsController::index');

$routes->post('users/register', 'User\UserRegisterController::register');