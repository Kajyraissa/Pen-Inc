<?php
if (PHP_SAPI === 'cli-server') {
    $requestPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $requestedFile = realpath(__DIR__ . $requestPath);
    $publicRoot = realpath(__DIR__);

    if (
        $requestedFile !== false
        && $publicRoot !== false
        && str_starts_with($requestedFile, $publicRoot . DIRECTORY_SEPARATOR)
        && is_file($requestedFile)
        && strtolower(pathinfo($requestedFile, PATHINFO_EXTENSION)) !== 'php'
    ) {
        return false;
    }
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

Flight::start();