<?php
session_start();
require_once 'dados.php';
require_once 'funcoes.php';
// Inicia a conversa com a Mel.
if (isset($_GET['limpar']) || !isset($_SESSION['chat'])) {
    $_SESSION['chat'] = [['autor'=>'bot','texto'=>menuBot()]];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mensagem = trim($_POST['mensagem'] ?? '');
    if ($mensagem !== '') {
        $_SESSION['chat'][] = ['autor'=>'cliente','texto'=>$mensagem];
        $_SESSION['chat'][] = ['autor'=>'bot','texto'=>responder($mensagem, $servicos)];
    }
    header('Location: atendimento.php');
    exit;
}
$titulo = 'Atendimento';
require 'cabecalho.php';
?>
<main class="container secao">
    <p class="sobretitulo">ESTAMOS AQUI PARA AJUDAR</p>
    <h1>Atendimento virtual</h1>
    <div class="cartao chat">
        <div class="linha">
            <div>
                <h2>🐾 Mel</h2>
                <p>Assistente virtual · respostas por menu</p>
            </div>
            <a class="link" href="?limpar=1">Nova conversa</a>
        </div>
        <div class="conversa">
            <?php foreach ($_SESSION['chat'] as $m): ?>
                <div class="msg <?= e($m['autor']) ?>"><?= nl2br(e($m['texto'])) ?></div>
            <?php endforeach; ?>
        </div>
        <form class="busca" method="post">
            <label>Sua mensagem
                <input name="mensagem" placeholder="Digite 1, 2, 3 ou 4">
            </label>
            <button class="btn">Enviar</button>
        </form>
    </div>
</main>
<?php require 'rodape.php'; ?>
