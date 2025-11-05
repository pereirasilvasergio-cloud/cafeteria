console.log('script.js carregado com sucesso!');  // Confirma carregamento

let carrinho = [];

// RENDERIZAR CARRINHO
function renderCarrinho() {
    const lista = document.getElementById('lista-itens');
    const total = carrinho.reduce((s, i) => s + (i.preco - (i.desconto || 0)) * i.quantidade, 0);
    lista.innerHTML = carrinho.map((item, i) => `
        <div class="item-carrinho">
            ${item.quantidade}x ${item.nome} - R$ ${((item.preco - (item.desconto || 0)) * item.quantidade).toFixed(2)}
            <button onclick="removerDoCarrinho(${i})" style="float:right;background:#e74c3c;color:white;border:none;padding:2px 6px;border-radius:4px;">X</button>
        </div>
    `).join('');
    document.getElementById('total').textContent = total.toFixed(2);
}

// ADICIONAR AO CARRINHO (AJAX)
function adicionarAoCarrinho(id) {
    console.log('Adicionando item ID:', id);  // Depuração
    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=adicionarCarrinho&id=${id}`
    })
    .then(res => {
        console.log('Resposta status:', res.status);  // Depuração
        if (!res.ok) {
            return res.text().then(text => { throw new Error(text); });  // Lê erro como text
        }
        return res.json();
    })
    .then(data => {
        console.log('Dados recebidos:', data);  // Depuração
        if (data.success) {
            carrinho = data.carrinho;
            renderCarrinho();
        } else {
            alert(data.error || 'Erro desconhecido');
        }
    })
    .catch(err => {
        console.error('Erro no fetch:', err);  // Captura e loga erros
        alert('Erro no servidor: ' + err.message);
    });
}

// REMOVER DO CARRINHO (AJAX)
function removerDoCarrinho(i) {
    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=removerCarrinho&index=${i}`
    })
    .then(res => {
        if (!res.ok) {
            return res.text().then(text => { throw new Error(text); });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            carrinho = data.carrinho;
            renderCarrinho();
        }
    })
    .catch(err => console.error('Erro no fetch:', err));
}

// FINALIZAR PEDIDO (AJAX)
function finalizarPedido() {
    if (carrinho.length === 0) return alert("Carrinho vazio!");
    const nome = document.getElementById('nome-cliente').value;
    const pagamento = document.getElementById('pagamento').value;

    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `action=finalizar&nome=${nome}&pagamento=${pagamento}`
    })
    .then(res => {
        if (!res.ok) {
            return res.text().then(text => { throw new Error(text); });
        }
        return res.json();
    })
    .then(data => {
        if (data.success) {
            alert(`Pedido finalizado!`);
            carrinho = [];
            renderCarrinho();
            document.getElementById('nome-cliente').value = '';
        } else {
            alert(data.error);
        }
    })
    .catch(err => console.error('Erro no fetch:', err));
}

// RENDERIZAR HISTÓRICO (AJAX)
function renderHistorico() {
    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=getHistorico'
    })
    .then(res => {
        if (!res.ok) {
            return res.text().then(text => { throw new Error(text); });
        }
        return res.json();
    })
    .then(pedidos => {
        const lista = document.getElementById('lista-pedidos');
        if (pedidos.length === 0) {
            lista.innerHTML = `<p style="text-align:center;color:#999;margin:20px 0;">Nenhum pedido registrado.</p>`;
            return;
        }
        lista.innerHTML = `
            <button class="btn-limpar-historico" onclick="limparHistorico()">Limpar Todo o Histórico</button>
            ${pedidos.map(p => `
                <div class="pedido-historico">
                    <strong>${p.nomeCliente}</strong> <small>— ${p.datapedido}</small><br>
                    R$ ${p.valortotalpedido.toFixed(2)} (itens)
                </div>
            `).join('')}
        `;
    })
    .catch(err => console.error('Erro no fetch:', err));
}

// LIMPAR HISTÓRICO (AJAX)
function limparHistorico() {
    if (confirm("Apagar todo o histórico?")) {
        fetch('index.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'action=limparHistorico'
        })
        .then(res => {
            if (!res.ok) {
                return res.text().then(text => { throw new Error(text); });
            }
            return res.json();
        })
        .then(data => {
            if (data.success) {
                alert("Histórico excluído!");
                renderHistorico();
            }
        })
        .catch(err => console.error('Erro no fetch:', err));
    }
}

// UPDATE DASHBOARD (AJAX)
function updateDashboard() {
    fetch('index.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=getDashboard'
    })
    .then(res => {
        if (!res.ok) {
            return res.text().then(text => { throw new Error(text); });
        }
        return res.json();
    })
    .then(data => {
        document.getElementById('stats').innerHTML = `
            <div class="stat"><strong>Vendas Hoje:</strong> R$ ${data.vendas.toFixed(2)}</div>
            <div class="stat"><strong>Pedidos:</strong> ${data.pedidos}</div>
            <div class="stat"><strong>Item Mais Vendido:</strong> ${data.maisVendido}</div>
        `;
    })
    .catch(err => console.error('Erro no fetch:', err));
}

// ABAS
function openTab(tab) {
    document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.getElementById(tab).classList.add('active');
    document.querySelector(`button[onclick="openTab('${tab}')"]`).classList.add('active');
    if (tab === 'historico') renderHistorico();
    if (tab === 'dashboard') updateDashboard();
}

// INICIAR
window.onload = () => {
    renderCarrinho();  // Carrinho inicia vazio
    renderHistorico();
    updateDashboard();
};