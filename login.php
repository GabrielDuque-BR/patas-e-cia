<?php
session_start();
require_once 'dados.php';
require_once 'funcoes.php';
$erro = '';
$email = trim($_POST['email'] ?? '');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $senha = $_POST['senha'] ?? '';
    if (isset($usuarios[$email]) && password_verify($senha, $usuarios[$email]['hash'])) {
        // Troca o ID da sessão para proteger o login.
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuarios[$email]['nome'];
        header('Location: admin.php');
        exit;
    }
    $erro = 'E-mail ou senha incorretos.';
}
$titulo = 'Área restrita';
require 'cabecalho.php';
?>
<main class="container secao">
    <div class="login">
        <p class="sobretitulo">ACESSO DA EQUIPE</p>
        <h1>Área restrita</h1>
        <?php if ($erro): ?>
            <div class="alerta erro"><?= e($erro) ?></div>
        <?php endif; ?>
        <form class="cartao" method="post">
            <label>E-mail
                <input name="email" value="<?= e($email) ?>" autocomplete="username">
            </label>
            <label>Senha
                <input type="password" name="senha" autocomplete="current-password">
            </label>
            <button class="btn">Entrar</button>
        </form>
    </div>
</main>
<?php require 'rodape.php'; ?>
