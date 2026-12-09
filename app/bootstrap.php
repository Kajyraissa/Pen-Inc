<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$dsn = 'sqlite:' . __DIR__ . '/../database/pen-inc.sqlite';

Flight::set('flight.views.path', __DIR__ . '/views');

Flight::register('db', 'PDO', [
    $dsn,
    null,
    null,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ],
]);

// Chargement unique : disponible pour toutes les routes et toutes les vues.
require_once __DIR__ . '/services/Auth.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';
require_once __DIR__ . '/services/CustomerService.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/CustomerController.php';

require_once __DIR__ . '/routes.php';
