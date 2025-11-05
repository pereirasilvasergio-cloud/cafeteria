<?php
require_once __DIR__ . '/../config/db.php';

class Produto {
    public static function getAll() {
        $pdo = DB::getInstance();
        $stmt = $pdo->query("SELECT * FROM produto ORDER BY categoria, descricao");
        return $stmt->fetchAll();
    }

    public static function getById($id) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("SELECT * FROM produto WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public static function updateEstoque($id, $qtd) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("UPDATE produto SET qtd = qtd - :qtd WHERE id = :id AND qtd >= :qtd");
        return $stmt->execute(['id' => $id, 'qtd' => $qtd]);
    }

    // Método para admin adicionar/editar produtos (simplificado)
    public static function create($data) {
        $pdo = DB::getInstance();
        $stmt = $pdo->prepare("INSERT INTO produto (codigo, descricao, unidademedida, qtd, valorunitario, caminhoImagem, categoria, insumos, desconto) VALUES (:codigo, :descricao, 'UN', :qtd, :valor, :imagem, :categoria, :insumos, :desconto)");
        $stmt->execute([
            'codigo' => $data['codigo'],
            'descricao' => $data['descricao'],
            'qtd' => $data['qtd'],
            'valor' => $data['valor'],
            'imagem' => $data['imagem'],
            'categoria' => $data['categoria'],
            'insumos' => $data['insumos'],
            'desconto' => $data['desconto'] ?? 0
        ]);
    }
}
?>