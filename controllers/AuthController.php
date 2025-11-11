<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function login() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (!empty($_SESSION['auth'])) {
            header('Location: ' . url_action('index','home'));
            exit;
        }

        require __DIR__ . '/../views/auth/login.php';
    }

    public function authenticate() {
        if (session_status() === PHP_SESSION_NONE) session_start();

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($username === '' || $password === '') {
            $_SESSION['flash_error'] = 'Debes ingresar usuario y contraseña.';
            $_SESSION['old'] = ['username' => $username];
            header('Location: ' . url_action('login','auth'));
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user) {
            $_SESSION['flash_error'] = 'Usuario no encontrado.';
            $_SESSION['old'] = ['username' => $username];
            header('Location: ' . url_action('login','auth'));
            exit;
        }

        if ($user['password'] !== $password) {
            $_SESSION['flash_error'] = 'Contraseña incorrecta.';
            $_SESSION['old'] = ['username' => $username];
            header('Location: ' . url_action('login','auth'));
            exit;
        }

        $_SESSION['auth'] = [
            'id'      => $user['id'],
            'nombre'  => $user['nombre'],
            'usuario' => $user['usuario'],
            'rol'     => $user['rol']
        ];
        session_regenerate_id(true);

        header('Location: ' . url_action('index','home'));
        exit;
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION = [];
        session_destroy();
        header('Location: ' . url_action('login','auth'));
        exit;
    }
}
