<?php
ini_set('display_errors', 1);  // Ativa erros para depuração
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../models/Produto.php';
// require_once __DIR__ . '/../views/header.php';  // Comente se não existir ou cause erro

// Handle AJAX requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    require_once __DIR__ . '/../controllers/PedidoController.php';
    switch ($_POST['action']) {
        case 'adicionarCarrinho':
            PedidoController::adicionarAoCarrinho();
            exit;
        case 'removerCarrinho':
            PedidoController::removerDoCarrinho();
            exit;
        case 'finalizar':
            PedidoController::finalizarPedido();
            exit;
        case 'getHistorico':
            PedidoController::getHistorico();
            exit;
        case 'limparHistorico':
            PedidoController::limparHistorico();
            exit;
        case 'getDashboard':
            PedidoController::getDashboard();
            exit;
    }
}

$produtos = Produto::getAll();
$categorias = array_unique(array_column($produtos, 'categoria'));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema CAFÉ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>☕ O QUE FAZER?</h1>
            <p>Sistema de Pedidos | Usuário: <?php echo $_SESSION['user']['nome']; ?> <a href="logout.php">Sair</a></p>
        </header>

        <div class="tabs">
            <button class="tab-btn active" onclick="openTab('pedido')">Novo Pedido</button>
            <button class="tab-btn" onclick="openTab('historico')">Histórico</button>
            <button class="tab-btn" onclick="openTab('dashboard')">Dashboard</button>
            <?php if ($_SESSION['user']['tipo'] == 1): ?>
                <button class="tab-btn" onclick="openTab('admin')">Admin</button>
            <?php endif; ?>
        </div>

        <!-- ABA: NOVO PEDIDO -->
        <div id="pedido" class="tab-content active">
            <div class="cardapio">
                <h2>Cardápio</h2>
                <div id="itens-cardapio">
                    <?php foreach ($categorias as $cat): ?>
                        <div class="categoria">
                            <h4><?php echo $cat; ?></h4>
                            <?php foreach ($produtos as $item): if ($item['categoria'] == $cat): ?>
                                <div class="item-cardapio <?php echo $item['desconto'] > 0 ? 'combo' : ''; ?>">
                                    <img class="item-imagem" src="<?php echo $item['caminhoImagem']; ?>" alt="<?php echo $item['descricao']; ?>">
                                    <div class="item-info">
                                        <strong><?php echo $item['descricao']; ?></strong>
                                        <small><?php echo $item['insumos']; ?></small>
                                        <div class="preco">
                                            <?php if ($item['desconto'] > 0): ?>
                                                <span class="preco-antigo">R$ <?php echo number_format($item['valorunitario'], 2); ?></span>
                                                <span class="preco-atual">R$ <?php echo number_format($item['valorunitario'] - $item['desconto'], 2); ?></span>
                                                <span class="desconto">-<?php echo $item['desconto']; ?></span>
                                            <?php else: ?>
                                                R$ <?php echo number_format($item['valorunitario'], 2); ?>
                                            <?php endif; ?>
                                            <?php if ($item['qtd'] < 10): ?>
                                                <span style="color:red;"> (Baixo estoque: <?php echo $item['qtd']; ?>)</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <button onclick="adicionarAoCarrinho(<?php echo $item['id']; ?>)">Adicionar</button>
                                </div>
                            <?php endif; endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="carrinho">
                <h2>Carrinho</h2>
                <input type="text" id="nome-cliente" placeholder="Nome do cliente (opcional)">
                <select id="pagamento">
                    <option value="dinheiro">Dinheiro</option>
                    <option value="cartao">Cartão</option>
                    <option value="pix">PIX</option>
                </select>
                <div id="lista-itens"></div>
                <div class="total">Total: R$ <span id="total">0.00</span></div>
                <button onclick="finalizarPedido()" class="btn-finalizar">Finalizar Pedido</button>
            </div>
        </div>

        <!-- ABA: HISTÓRICO -->
        <div id="historico" class="tab-content">
            <h2>Pedidos Finalizados</h2>
            <div id="lista-pedidos"></div>
        </div>

        <!-- ABA: DASHBOARD -->
        <div id="dashboard" class="tab-content">
            <h2>Dashboard do Dia</h2>
            <div class="stats" id="stats"></div>
        </div>

        <!-- ABA: ADMIN (simples, adicione mais se necessário) -->
        <div id="admin" class="tab-content">
            <h2>Gerenciar Produtos</h2>
            <!-- Form para adicionar produto -->
            <form method="POST" action="index.php" enctype="multipart/form-data">
                <input type="hidden" name="action" value="createProduto">
                <input type="text" name="codigo" placeholder="Código" required>
                <input type="text" name="descricao" placeholder="Descrição" required>
                <input type="number" name="qtd" placeholder="Quantidade" required>
                <input type="number" step="0.01" name="valor" placeholder="Valor" required>
                <input type="file" name="imagem" accept="image/*">
                <input type="text" name="categoria" placeholder="Categoria" required>
                <input type="text" name="insumos" placeholder="Insumos">
                <input type="number" step="0.01" name="desconto" placeholder="Desconto (opcional)">
                <button type="submit">Adicionar Produto</button>
            </form>
        </div>
    </div>
    <script src="script.js"></script> 
</body>
</html>
<?php
// Handle admin actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'createProduto') {
    require_once __DIR__ . '/../controllers/ProdutoController.php';
    ProdutoController::create();
}
?>