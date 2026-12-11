<?php

class Auth
{
    public static function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function check()
    {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    public static function user()
    {
        self::startSession();
        return self::check() ? $_SESSION : null;
    }

    public static function roleId()
    {
        self::startSession();
        return self::check() ? (int) $_SESSION['user_role_id'] : null;
    }

    public static function hasRole(array $roles)
    {
        $roleId = self::roleId();
        return $roleId !== null && in_array($roleId, array_map('intval', $roles), true);
    }

    public static function landingPath(): string
    {
        return self::hasRole([2, 3]) ? '/customers' : '/index';
    }

    public static function requireLogin()
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        if (!self::check()) {
            Flight::redirect('/login');
            exit;
        }
    }

    public static function requireRole(array $roles)
    {
        self::requireLogin();

        if (!self::hasRole($roles)) {
            http_response_code(403);
            Flight::render('auth/403');
            exit;
        }
    }

    public static function login(array $user)
    {
        self::startSession();
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = trim($user['prenom'] . ' ' . $user['nom']);
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role_id'] = (int) $user['id_role'];
        $_SESSION['user_role_name'] = $user['role_name'] ?? '';
    }

    public static function logout()
    {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'], $params['domain'],
                $params['secure'], $params['httponly']
            );
        }

        session_destroy();
    }
}
