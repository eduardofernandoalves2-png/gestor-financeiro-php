<?php
require_once 'session.php';
require_once 'funcoes.php';

verificarLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $valor = floatval($_POST['valor'] ?? 0);
    $tipo = $_POST['tipo'] ?? '';

    if ($nome !== '' && $valor > 0 && ($tipo === 'receita' || $tipo === 'despesa')) {
        $_SESSION['transacoes'][] = [
            'nome' => $nome,
            'valor' => $valor,
            'tipo' => $tipo,
            'data' => date('d/m/Y H:i:s')
        ];
    }

    header('Location: index.php');
    exit();
}

$totais = calcularTotais($_SESSION['transacoes']);
$tituloPagina = 'Dashboard - MyWallet';
include 'header.php';
?>

<section class="dashboard-page">
    <div class="dashboard-container">
        <header class="topbar">
            <div class="brand">MyWallet</div>
            <div class="topbar-right">
                <span>Olá, <?= htmlspecialchars($_SESSION['usuario'] ?? 'Admin') ?></span>
                <a href="logout.php" class="btn-sair">Sair</a>
            </div>
        </header>

        <div class="cards-resumo">
            <div class="resumo-card receita-card">
                <p>Total Receitas</p>
                <h2><?= formatarReal($totais['receitas']) ?></h2>
            </div>

            <div class="resumo-card despesa-card">
                <p>Total Despesas</p>
                <h2><?= formatarReal($totais['despesas']) ?></h2>
            </div>

            <div class="resumo-card saldo-card">
                <p>Saldo Disponível</p>
                <h2><?= formatarReal($totais['saldo']) ?></h2>
            </div>
        </div>

        <div class="painel">
            <h3>Nova Transação</h3>

            <form method="POST" action="index.php" class="transacao-form">
                <div class="campo">
                    <label for="nome">Descrição</label>
                    <input type="text" id="nome" name="nome" placeholder="Ex: Salário, Aluguel..." required>
                </div>

                <div class="campo">
                    <label for="valor">Valor</label>
                    <input type="number" id="valor" name="valor" step="0.01" min="0.01" placeholder="0,00" required>
                </div>

                <div class="campo">
                    <label for="tipo">Tipo</label>
                    <select id="tipo" name="tipo" required>
                        <option value="receita">Receita</option>
                        <option value="despesa">Despesa</option>
                    </select>
                </div>

                <div class="campo botao-campo">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn-add">Adicionar</button>
                </div>
            </form>

            <div class="acoes-centro">
                <a href="historico.php" class="btn-historico">Ver Detalhes do Histórico</a>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>