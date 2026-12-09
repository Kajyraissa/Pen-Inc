<?php
 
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
    Auth::check() ? Flight::redirect('/customers') : Flight::redirect('/login');
});
 
// --- Clients ---
// Attention à l'ordre : /customers/new doit être déclarée AVANT /customers/@id.
Flight::route('GET /customers', function () {
    Auth::requireLogin();
    CustomerController::index();
});
 
Flight::route('GET /customers/new', function () {
    Auth::requireRole([2, 3]);
    CustomerController::showCreate();
});
 
Flight::route('POST /customers', function () {
    Auth::requireRole([2, 3]);
    CustomerController::create();
});
 
Flight::route('GET /customers/@id', function ($id) {
    Auth::requireLogin();
    CustomerController::customerDetail($id);
});
 
// --- Dashboard et pages protégées par rôle ---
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
 