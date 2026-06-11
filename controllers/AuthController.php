<?php

class AuthController
{
    public function showLogin()
    {
        if (Auth::check()) {
            redirect('index.php?page=dashboard');
        }

        require_once 'views/auth/login.php';
    }

    public function login()
    {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Invalid request.'
            ];

            redirect('index.php');
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Invalid credentials.'
            ];

            redirect('index.php');
        }

        if ((int)$user['is_active'] !== 1) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Account suspended.'
            ];

            redirect('index.php');
        }

        if (!password_verify($password, $user['password'])) {
            $_SESSION['flash'] = [
                'type' => 'danger',
                'message' => 'Invalid credentials.'
            ];

            redirect('index.php');
        }

        Auth::login($user);

        redirect('index.php?page=dashboard');
    }

    public function logout()
    {
        if (!CSRF::validateToken($_POST['csrf_token'] ?? '')) {
            redirect('index.php?page=dashboard');
        }

        Auth::logout();
    }
}