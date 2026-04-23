<?php
require_once 'session.php';
require_once 'funcoes.php';

verificarLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limpar_historico'])) {
    $_SESSION['transacoes'] = [];
    header('Location: historico.php');
    exit();
}

$transacoes = $_SESSION['transacoes'];
$totais = calcularTotais($transacoes);
$totalDesp = totalDespesas($transacoes);

$tituloPagina = 'Histórico - MyWallet';
include 'header.php';
?>

<section class="dashboard-page">
    <div class="dashboard-container">
        <header class="topbar">
            <div class="brand">MyWallet</div>
            <div class="topbar-right">
                <a href="index.php" class="btn-voltar">Voltar</a>
                <a href="logout.php" class="btn-sair">Sair</a>
            </div>
        </header>

        <section class="historico-box historico-show">
            <div class="historico-topo">
                <h3>Histórico de Movimentações</h3>

                <form method="POST" action="historico.php">
                    <button type="submit" name="limpar_historico" class="btn-zerar">Zerar</button>
                </form>
            </div>

            <?php if (count($transacoes) > 0): ?>
                <div class="tabela-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th>Valor</th>
                                <th>Impacto no Saldo</th>
                                <th>% da Despesa</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($transacoes as $t): ?>
                                <tr>
                                    <td><?= htmlspecialchars($t['data']) ?></td>
                                    <td><?= htmlspecialchars($t['nome']) ?></td>
                                    <td>
                                        <span class="<?= $t['tipo'] === 'receita' ? 'tipo-receita' : 'tipo-despesa' ?>">
                                            <?= ucfirst(htmlspecialchars($t['tipo'])) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?= $t['tipo'] === 'despesa' ? '- ' : '+ ' ?>
                                        <?= formatarReal($t['valor']) ?>
                                    </td>
                                    <td>
                                        <?= $t['tipo'] === 'receita' ? '+ ' : '- ' ?>
                                        <?= formatarReal($t['valor']) ?>
                                    </td>
                                    <td>
                                        <?php if ($t['tipo'] === 'despesa'): ?>
                                            <?= number_format(percentualDespesa($t['valor'], $totalDesp), 2, ',', '.') ?>%
                                        <?php else: ?>
                                            --
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="resumo-final">
                    <p><strong>Total de Receitas:</strong> <?= formatarReal($totais['receitas']) ?></p>
                    <p><strong>Total de Despesas:</strong> <?= formatarReal($totais['despesas']) ?></p>
                    <p><strong>Saldo Atual:</strong> <?= formatarReal($totais['saldo']) ?></p>
                </div>
            <?php else: ?>
                <p class="sem-dados">Nenhuma transação cadastrada.</p>
            <?php endif; ?>
        </section>
    </div>
</section>

<?php include 'footer.php'; ?>