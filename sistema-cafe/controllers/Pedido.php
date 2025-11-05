<?php
require_once __DIR__ . '/../config/db.php';

class Pedido {
    public static function create($data) {
        $pdo = DB::getInstance();
        $pdo->beginTransaction();

        try {
            // Inserir pedido
            $stmt = $pdo->prepare("INSERT INTO pedido (datapedido, idcliente, valortotalpedido, idusuario, status, metododepagamento) VALUES (CURDATE(), :cliente, :total, :usuario, 'fechado', :pagamento)");
            $stmt->execute([
                'cliente' => $data['idcliente'],
                'total' => $data['total'],
                'usuario' => $data['idusuario'],
                'pagamento' => $data['pagamento'] ?? 'dinheiro'
            ]);
            $pedidoId = $pdo->lastInsertId();

            // Inserir itens
            foreach ($data['itens'] as $item) {
                $stmt = $pdo->prepare("INSERT INTO itempedido (idpedido, idproduto, qtd, valorunitario) VALUES (:pedido, :produto, :qtd, :valor)");
                $stmt->execute([
                    'pedido' => $pedidoId,
                    'produto' => $item['id'],
                    'qtd' => $item['quantidade'],
                    'valor' => $item['valorunitario'] - ($item['desconto'] ?? 0)
                ]);

                // Atualizar estoque
                Produto::updateEstoque($item['id'], $item['quantidade']);
            }

            $pdo->commit();
            return $pedidoId;
        } catch (Exception $e) {
            $pdo->rollback();
            throw $e;
        }
    }

    public static function getHistorico() {
        $pdo = DB::getInstance();
        $stmt = $pdo->query("SELECT p.*, c.nome as nomeCliente FROM pedido p JOIN cliente c ON p.idcliente = c.id ORDER BY datapedido DESC");
        return $stmt->fetchAll();
    }

    public static function limparHistorico() {
        $pdo = DB::getInstance();
        $pdo->exec("DELETE FROM itempedido");
        $pdo->exec("DELETE FROM pedido");
    }

    public static function getDashboard() {
        $pdo = DB::getInstance();
        $hoje = date('Y-m-d');

        // Vendas hoje
        $stmt = $pdo->prepare("SELECT SUM(valortotalpedido) as vendas FROM pedido WHERE datapedido = :hoje");
        $stmt->execute(['hoje' => $hoje]);
        $vendas = $stmt->fetch()['vendas'] ?? 0;

        // Pedidos hoje
        $stmt = $pdo->prepare("SELECT COUNT(*) as pedidos FROM pedido WHERE datapedido = :hoje");
        $stmt->execute(['hoje' => $hoje]);
        $pedidosCount = $stmt->fetch()['pedidos'];

        // Item mais vendido
        $stmt = $pdo->prepare("SELECT pr.descricao, SUM(ip.qtd) as qtd FROM itempedido ip JOIN produto pr ON ip.idproduto = pr.id JOIN pedido p ON ip.idpedido = p.id WHERE p.datapedido = :hoje GROUP BY pr.id ORDER BY qtd DESC LIMIT 1");
        $stmt->execute(['hoje' => $hoje]);
        $maisVendido = $stmt->fetch() ?? ['descricao' => '-', 'qtd' => 0];

        return ['vendas' => $vendas, 'pedidos' => $pedidosCount, 'maisVendido' => $maisVendido['descricao'] . ' (' . $maisVendido['qtd'] . 'x)'];
    }
}
?>