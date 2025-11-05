<?php
require_once __DIR__ . '/../config/db.php';

class Cliente {
    public static function getOrCreate($nome) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("SELECT id FROM cliente WHERE nome = :nome");
        $stmt->execute(['nome' => $nome]);
        $cliente = $stmt->fetch();

        if (!$cliente) {
            // Cria novo cliente (simplificado, use código único gerado)
            $codigo = rand(1000, 9999);
            $stmt = $pdo->prepare("INSERT INTO cliente (codigo, nome, telefone, datanascimento, email, pontos_fidelidade) VALUES (:codigo, :nome, '', '2000-01-01', '', 0)");
            $stmt->execute(['codigo' => $codigo, 'nome' => $nome]);
            return $pdo->lastInsertId();
        }
        return $cliente['id'];
    }

    public static function addPontos($id, $pontos) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("UPDATE cliente SET pontos_fidelidade = pontos_fidelidade + :pontos WHERE id = :id");
        $stmt->execute(['id' => $id, 'pontos' => $pontos]);
    }
}
?>