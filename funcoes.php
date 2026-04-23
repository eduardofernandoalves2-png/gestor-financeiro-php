<?php

function calcularTotais($transacoes) {
    $receitas = 0;
    $despesas = 0;

    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'receita') {
            $receitas += $t['valor'];
        } else {
            $despesas += $t['valor'];
        }
    }

    return [
        'receitas' => $receitas,
        'despesas' => $despesas,
        'saldo' => $receitas - $despesas
    ];
}

function formatarReal($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

function totalDespesas($transacoes) {
    $total = 0;

    foreach ($transacoes as $t) {
        if ($t['tipo'] === 'despesa') {
            $total += $t['valor'];
        }
    }

    return $total;
}

function percentualDespesa($valor, $totalDespesas) {
    if ($totalDespesas <= 0) {
        return 0;
    }

    return ($valor / $totalDespesas) * 100;
}

function verificarLogin() {
    if (!isset($_SESSION['logado']) || $_SESSION['logado'] !== true) {
        header('Location: login.php');
        exit();
    }
}
?>