<?php
class Auth {
    public static function startSession() {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function check() {
        self::startSession();
        return isset($_SESSION['user']);
    }

    public static function user() {
        self::startSession();
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin() {
        if (!self::check()) {
            header('Location: ' . BASE_URL . '/auth/login');
            exit;
        }
    }

    public static function login($userData) {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => $userData['id'],
            'username' => $userData['username'],
            'nama' => $userData['nama'],
            'role' => $userData['role']
        ];
        self::generateCsrfToken();
    }

    public static function logout() {
        self::startSession();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
    }

    public static function generateCsrfToken() {
        self::startSession();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrfToken($token) {
        self::startSession();
        if (empty($_SESSION['csrf_token']) || empty($token)) {
            return false;
        }
        return hash_equals($_SESSION['csrf_token'], $token);
    }
}
