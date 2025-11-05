<?php
require_once __DIR__ . '/../models/Pedido.php';
require_once __DIR__ . '/../models/Cliente.php';
require_once __DIR__ . '/../models/Produto.php';

class PedidoController {
    public static function adicionarAoCarrinho() {
        header('Content-Type: application/json');  // Garante saída JSON
        session_start();
        if (!isset($_SESSION['carrinho'])) $_SESSION['carrinho'] = [];

        $id = $_POST['id'] ?? null;
        if (!$id) {
            echo json_encode(['success' => false, 'error' => 'ID do produto não informado']);
            exit;
        }

        $produto = Produto::getById($id);
        if (!$produto) {
            echo json_encode(['success' => false, 'error' => 'Produto não encontrado']);
            exit;
        }

        if ($produto['qtd'] < 1) {
            echo json_encode(['success' => false, 'error' => 'Estoque insuficiente']);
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
                'desconto' => $produto['desconto'] ?? 0,
                'quantidade' => 1
            ];
        }

        // Atualiza estoque (diminui 1)
        Produto::updateEstoque($id, 1);

        echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
        exit;
    }

    public static function removerDoCarrinho() {
        header('Content-Type: application/json');
        session_start();
        $index = $_POST['index'] ?? null;
        if ($index === null || !isset($_SESSION['carrinho'][$index])) {
            echo json_encode(['success' => false, 'error' => 'Índice inválido']);
            exit;
        }

        if ($_SESSION['carrinho'][$index]['quantidade'] > 1) {
            $_SESSION['carrinho'][$index]['quantidade']--;
            // Restaura estoque (aumenta 1)
            Produto::updateEstoque($_SESSION['carrinho'][$index]['id'], -1);
        } else {
            // Restaura estoque completo
            Produto::updateEstoque($_SESSION['carrinho'][$index]['id'], -$_SESSION['carrinho'][$index]['quantidade']);
            unset($_SESSION['carrinho'][$index]);
        }
        $_SESSION['carrinho'] = array_values($_SESSION['carrinho']);

        echo json_encode(['success' => true, 'carrinho' => $_SESSION['carrinho']]);
        exit;
    }

    public static function finalizarPedido() {
        header('Content-Type: application/json');
        session_start();
        if (!isset($_SESSION['user']) || empty($_SESSION['carrinho'])) {
            echo json_encode(['success' => false, 'error' => 'Sessão inválida ou carrinho vazio']);
            exit;
        }

        $nome = $_POST['nome'] ?? 'Balcão';
        $idcliente = Cliente::getOrCreate($nome);
        $total = array_reduce($_SESSION['carrinho'], function($s, $i) {
            return $s + ($i['preco'] - ($i['desconto'] ?? 0)) * $i['quantidade'];
        }, 0);

        // Verificar estoque para todos itens
        foreach ($_SESSION['carrinho'] as $item) {
            $prod = Produto::getById($item['id']);
            if (!$prod || $prod['qtd'] < $item['quantidade']) {
                echo json_encode(['success' => false, 'error' => 'Estoque insuficiente para ' . $item['nome']]);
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
        exit;
    }

    public static function getHistorico() {
        header('Content-Type: application/json');
        echo json_encode(Pedido::getHistorico());
        exit;
    }

    public static function limparHistorico() {
        header('Content-Type: application/json');
        Pedido::limparHistorico();
        echo json_encode(['success' => true]);
        exit;
    }

    public static function getDashboard() {
        header('Content-Type: application/json');
        echo json_encode(Pedido::getDashboard());
        exit;
    }
}
?>