<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/services/CustomerService.php';
require_once __DIR__ . '/controllers/CustomerController.php';

Flight::route('GET /register', ['AuthController', 'showRegister']);
Flight::route('POST /register', ['AuthController', 'postRegister']);
Flight::route('POST /api/validate/register', ['AuthController', 'validateRegisterAjax']);

Flight::route('GET /customers', ['CustomerController', 'index']);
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

Flight::route('GET /', function () {
    Auth::check() ? Flight::redirect('/dashboard') : Flight::redirect('/login');
});

Flight::route('GET /dashboard', function () {
    Auth::requireLogin();
    Flight::render('auth/index');
});

Flight::route('GET /reports', function () {
    Auth::requireRole([2, 3]);
    Flight::render('auth/reports');
});

Flight::route('GET /settings', function () {
    Auth::requireRole([2, 3]);
    Flight::render('auth/settings');
});

Flight::route('GET /users', function () {
    Auth::requireRole([3]);
    Flight::render('auth/users');
});

Flight::route('GET /security', function () {
    Auth::requireRole([3]);
    Flight::render('auth/security');
});
