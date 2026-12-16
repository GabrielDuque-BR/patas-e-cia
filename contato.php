<?php
require_once 'dados.php';
require_once 'funcoes.php';
$erros = [];
$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$assunto = trim($_POST['assunto'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');
$cep = preg_replace('/\D/', '', $_GET['cep'] ?? '');
$endereco = [];

// Consulta o CEP.
if (isset($_GET['cep'])) {
    if (strlen($cep) === 8) {
        $endereco = buscarJson('https://viacep.com.br/ws/' . $cep . '/json/') ?? [];
    }
    if (!$endereco || !empty($endereco['erro'])) {
        $erros[] = 'CEP não encontrado ou consulta indisponível.';
    }
}

// Confere o formulário antes de enviar.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($nome === '') {
        $erros[] = 'Informe seu nome.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }
    if (mb_strlen($mensagem) < 10) {
        $erros[] = 'A mensagem precisa ter pelo menos 10 caracteres.';
    }
    if (!$erros) {
        $arquivo = 'dados/mensagens.json';
        $lista = lerJson($arquivo);
        $lista[] = ['nome'=>$nome, 'email'=>$email, 'assunto'=>$assunto, 'mensagem'=>$mensagem];
        if (salvarJson($arquivo, $lista)) {
            header('Location: contato.php?enviado=' . urlencode($nome));
            exit;
        }
        $erros[] = 'Não foi possível salvar a mensagem.';
    }
}
$titulo = 'Contato';
require 'cabecalho.php';
?>
<main class="container secao">
    <p class="sobretitulo">FALE COM A GENTE</p>
    <h1>Contato</h1>
    <?php if (isset($_GET['enviado'])): ?>
        <div class="alerta sucesso">
            Obrigado, <?= e($_GET['enviado']) ?>! Sua mensagem foi registrada.
        </div>
    <?php endif; ?>
    <?php foreach ($erros as $erro): ?>
        <p class="alerta erro"><?= e($erro) ?></p>
    <?php endforeach; ?>
    <div class="duas-colunas">
        <form class="cartao" method="post" action="contato.php">
            <h2>Envie uma mensagem</h2>
            <label>
                Nome
                <input name="nome" value="<?= e($nome) ?>">
            </label>
            <label>
                E-mail
                <input name="email" value="<?= e($email) ?>">
            </label>
            <label>
                Assunto
                <input name="assunto" value="<?= e($assunto) ?>">
            </label>
            <label>
                Mensagem
                <textarea name="mensagem" rows="5"><?= e($mensagem) ?></textarea>
            </label>
            <button class="btn">Enviar mensagem</button>
        </form>
        <div>
            <form class="cartao" method="get">
                <h2>Leva e traz</h2>
                <p>Consulte seu endereço pelo CEP.</p>
                <label>
                    CEP
                    <input name="cep" value="<?= e($cep) ?>" placeholder="00000-000">
                </label>
                <button class="btn secundario">Consultar CEP</button>
                <label>
                    Rua
                    <input name="rua" readonly value="<?= e($endereco['logradouro'] ?? '') ?>">
                </label>
                <label>
                    Bairro
                    <input name="bairro" readonly value="<?= e($endereco['bairro'] ?? '') ?>">
                </label>
                <label>
                    Cidade
                    <input name="cidade" readonly value="<?= e(isset($endereco['localidade']) ? $endereco['localidade'] . '/' . $endereco['uf'] : '') ?>">
                </label>
            </form>
        </div>
    </div>
</main>
<?php require 'rodape.php'; ?>
