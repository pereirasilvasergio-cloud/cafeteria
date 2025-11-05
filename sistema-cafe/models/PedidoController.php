<?php
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Produto.php';

class PedidoController {
    public static function adicionarAoCarrinho() {
        session_start();
        if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];

        $id = $_POST['id'];
        $produto = Produto::getById($id);
        if ($produto['qtd'] < 1) {
            echo json_encode(['error' => 'Estoque insuficiente']);
            exit;
        }

        $existente = array_search($id, array_column($_SESSION['carrinho'], 'id'));
        if ($existente !== false) {
            $_SESSION['carrinho'][$existente]['quantidade']++;
        } else {
            $_SESSION['carrinho'][] = [
                'id' => $produto['id'],
                'nome' => $produto['descricao'],
                'preco' => $produto['valorunitario'],
                'desconto' => $produto['desconto'],
                'quantidade' => 1
            ];
        }
        echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
    }

    public static function removerDoCarrinho() {
        session_start();
        $index = $_POST['index'];
        if (isset($_SESSION['carrinho'][$index])) {
            if ($_SESSION['carrinho'][$index]['quantidade'] > 1) {
                $_SESSION['carrinho'][$index]['quantidade']--;
            } else {
                unset($_SESSION['carrinho'][$index]);
            }
            $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);
        }
        echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
    }

    public static function finalizarPedido() {
        session_start();
        if (!isset($_SESSION['user']) || empty($_SESSION['carrinho'])) {
            echo json_encode(['error' => 'Sessão inválida ou carrinho vazio']);
            exit;
        }

        $nome = $_POST['nome'] ?? 'Balcão';
        $idcliente = Cliente::getOrCreate($nome);
        $total = array_reduce($_SESSION['carrinho'], function($s, $i) {
            return $s + ($i['preco'] - $i['desconto']) * $i['quantidade'];
        }, 0);

        // Verificar estoque para todos itens
        foreach ($_SESSION['carrinho'] as $item) {
            $prod = Produto::getById($item['id']);
            if ($prod['qtd'] < $item['quantidade']) {
                echo json_encode(['error' => 'Estoque insuficiente para ' . $item['nome']]);
                exit;
            }
        }

        $data = [
            'idcliente' => $idcliente,
            'total' => $total,
            'idusuario' => $_SESSION['user']['id'],
            'itens' => $_SESSION['carrinho'],
            'pagamento' => $_POST['pagamento'] ?? 'dinheiro'
        ];

        Pedido::create($data);

        // Adicionar pontos de fidelidade
        $pontos = floor($total / 10);
        Cliente::addPontos($idcliente, $pontos);

        unset($_SESSION['carrinho']);
        echo json_encode(['success' => true]);
    }

    public static function getHistorico() {
        echo json_encode(Pedido::getHistorico());
    }

    public static function limparHistorico() {
        Pedido::limparHistorico();
        echo json_encode(['success' => true]);
    }

    public static function getDashboard() {
        echo json_encode(Pedido::getDashboard());
    }
}
?>