<?php
 
require_once __DIR__ . '/services/ListParams.php';
require_once __DIR__ . '/services/FormToken.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/services/OrderService.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/services/CustomerService.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/services/ProductService.php';
require_once __DIR__ . '/controllers/ProductController.php';

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /customers', function () {
    Auth::requireLogin();
    Auth::requireRole([2, 3]);
    CustomerController::index();
});

Flight::route('GET /customers/new', ['CustomerController', 'showCreate']);
Flight::route('POST /customers', ['CustomerController', 'create']);
Flight::route('GET /customers/@id/edit', ['CustomerController', 'showEdit']);
Flight::route('POST /customers/@id/edit', ['CustomerController', 'update']);
Flight::route('GET /customers/@id/delete', ['CustomerController', 'showConfirmation']);
Flight::route('POST /customers/@id/delete', ['CustomerController', 'delete']);
Flight::route('GET /customers/@id', ['CustomerController', 'customerDetail']);

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);
 
Flight::route('GET /login', ['AuthController', 'showLogin']);
Flight::route('POST /login', ['AuthController', 'login']);
Flight::route('GET /logout', ['AuthController', 'logout']);

Flight::route('GET /orders', ['OrderController', 'index']);

Flight::route('GET /products', ['ProductController', 'index']);
Flight::route('GET /products/list', ['ProductController', 'liste']);
Flight::route('GET /products/new', ['ProductController', 'showCreate']);
Flight::route('POST /products', ['ProductController', 'create']);
Flight::route('GET /products/@id/edit', ['ProductController', 'showEdit']);
Flight::route('POST /products/@id/edit', ['ProductController', 'update']);
Flight::route('GET /products/@id', ['ProductController', 'productDetail']);
 
Flight::route('GET /', function () {
    Flight::redirect('/products');
});

Flight::route('GET /index', function () {
    if (Auth::hasRole([2, 3])) {
        Flight::redirect('/customers');
        return;
    }

    Flight::redirect('/products');
});
 