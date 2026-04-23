<?php
require_once 'session.php';

$usuarioCorreto = 'admin';
$hashCorreto = password_hash('1234', PASSWORD_DEFAULT);
$erro = '';

if (isset($_SESSION['logado']) && $_SESSION['logado'] === true) {
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    if ($usuario === $usuarioCorreto && password_verify($senha, $hashCorreto)) {
        $_SESSION['logado'] = true;
        $_SESSION['usuario'] = $usuarioCorreto;
        header('Location: index.php');
        exit();
    } else {
        $erro = 'Usuário ou senha inválidos.';
    }
}

$tituloPagina = 'Login - MyWallet';
include 'header.php';
?>

<section class="login-page">
    <div class="login-card">
        <div class="login-top">
            <div class="wallet-icon">▭</div>
            <h1>MyWallet</h1>
            <p>Gestão Financeira Pessoal</p>
        </div>

        <div class="login-body">
            <form method="POST" action="login.php">
                <label for="usuario">USUARIO</label>
                <div class="input-group">
                    <span class="input-icon"></span>
                    <input type="text" id="usuario" name="usuario" placeholder="admin" required>
                </div>

                <label for="senha">SENHA</label>
                <div class="input-group">
                    <span class="input-icon"></span>
                    <input type="password" id="senha" name="senha" placeholder="••••••" required>
                </div>

                <button type="submit" class="login-btn">ENTRAR NO SISTEMA</button>

                <?php if (!empty($erro)): ?>
                    <p class="mensagem erro"><?= htmlspecialchars($erro) ?></p>
                <?php endif; ?>
            </form>
        </div>

        <div class="login-footer">
            PHP Projeto academico © 2026
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>