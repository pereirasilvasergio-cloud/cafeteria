<?php
require_once __DIR__ . '/../models/Produto.php';

class ProdutoController {
    // Exemplo simples para admin adicionar produto (adicione form em index.php para admin)
    public static function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['user']['tipo'] == 1) {
            // Handle upload de imagem
            $imagem = 'http://localhost/sistema-cafe/public/uploads/' . basename($_FILES['imagem']['name']);
            move_uploaded_file($_FILES['imagem']['tmp_name'], __DIR__ . '/../public/uploads/' . basename($_FILES['imagem']['name']));

            $data = [
                'codigo' => $_POST['codigo'],
                'descricao' => $_POST['descricao'],
                'qtd' => $_POST['qtd'],
                'valor' => $_POST['valor'],
                'imagem' => $imagem,
                'categoria' => $_POST['categoria'],
                'insumos' => $_POST['insumos'],
                'desconto' => $_POST['desconto']
            ];
            Produto::create($data);
        }
    }
}
?>