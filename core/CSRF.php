<?php

class CSRF
{
    public static function generateToken()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function validateToken($token)
    {
        if (
            empty($_SESSION['csrf_token']) ||
            empty($token)
        ) {
            return false;
        }

        $isValid = hash_equals($_SESSION['csrf_token'], $token);

        if ($isValid) {
            unset($_SESSION['csrf_token']);
        }

        return $isValid;
    }
}