<?php
require_once __DIR__ . '/../models/Usuario.php';

class AuthController {
    public static function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login = $_POST['login'];
            $senha = $_POST['senha'];
            $user = Usuario::login($login, $senha);

            if ($user) {
                session_start();
                $_SESSION['user'] = $user;
                header('Location: /sistema-cafe/public/index.php');
                exit;
            } else {
                echo 'Login inválido';
            }
        }
    }

    public static function logout() {
        session_start();
        session_destroy();
        header('Location: /sistema-cafe/public/login.php');
        exit;
    }
}
?>