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

$connectedPages = [
    '/analytics' => 'auth/analytics',
    '/calendar' => 'auth/calendar',
    '/forms' => 'auth/forms',
    '/help' => 'auth/help',
    '/messages' => 'auth/messages',
    '/orders' => 'auth/orders',
    '/products' => 'auth/products',
    '/elements' => 'auth/elements',
    '/elements-alerts' => 'auth/elements-alerts',
    '/elements-badges' => 'auth/elements-badges',
    '/elements-buttons' => 'auth/elements-buttons',
    '/elements-cards' => 'auth/elements-cards',
    '/elements-forms' => 'auth/elements-forms',
    '/elements-modals' => 'auth/elements-modals',
    '/elements-tables' => 'auth/elements-tables',
    '/files' => 'auth/files',
];

foreach ($connectedPages as $route => $view) {
    Flight::route('GET ' . $route, function () use ($view) {
        Auth::requireRole([1, 2, 3]);
        Flight::render($view);
    });
}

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
