<?php
require_once __DIR__ . '/../config/db.php';

class Usuario {
    public static function login($login, $senha) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM usuario WHERE login = :login");
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch();

        if ($user && password_verify($senha, $user['senha'])) {
            return $user;
        }
        return false;
    }
}
?>