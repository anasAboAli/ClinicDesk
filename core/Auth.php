<?php

class Auth
{
    public static function login($user)
    {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role']
        ];
    }

    public static function logout()
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        redirect('index.php');
    }

    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function currentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function role()
    {
        return $_SESSION['user']['role'] ?? '';
    }

    public static function requireRole(...$roles)
    {
        if (!self::check()) {
            header('Location: index.php');
            exit;
        }

        if (!in_array(self::role(), $roles)) {
            header('Location: index.php?page=error403');
            exit;
        }
    }
}