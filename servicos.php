<?php
require_once 'dados.php';
require_once 'funcoes.php';
$busca = trim($_GET['busca'] ?? '');
$categoria = $_GET['categoria'] ?? '';
$encontrados = [];
// Busca sem diferenciar maiúsculas e acentos.
$buscaNormalizada = normalizarTexto($busca);
foreach ($servicos as $s) {
    if ($busca !== '' && strpos(normalizarTexto($s['nome']), $buscaNormalizada) === false) {
        continue;
    }
    if ($categoria !== '' && $s['categoria'] !== $categoria) {
        continue;
    }
    $encontrados[] = $s;
}
$titulo = 'Serviços';
require 'cabecalho.php';
?>
<main class="container secao">
    <p class="sobretitulo">PARA CADA NECESSIDADE</p>
    <h1>Nossos serviços</h1>
    <form class="busca" method="get">
        <label>Buscar serviço
            <input type="search" name="busca" placeholder="Ex.: banho" value="<?= e($busca) ?>">
        </label>
        <label>Categoria
            <select name="categoria">
                <option value="">Todas as categorias</option>
                <?php foreach (['Higiene','Saúde','Hospedagem'] as $c): ?>
                    <option <?= $categoria === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="btn">Buscar</button>
    </form>
    <p class="resultado"><?= count($encontrados) ?> serviço(s) encontrado(s)</p>
    <?php if (count($encontrados) === 0): ?>
        <p class="vazio">Nenhum serviço encontrado. Tente outra palavra.</p>
    <?php else: ?>
        <div class="grade">
            <?php foreach ($encontrados as $s): ?>
                <article class="servico">
                    <span class="icone"><?= e($s['icone']) ?></span>
                    <span class="categoria"><?= e($s['categoria']) ?></span>
                    <h3><?= e($s['nome']) ?></h3>
                    <p><?= e($s['descricao']) ?></p>
                    <p class="preco"><?= formatarPreco($s['preco']) ?></p>
                    <a class="link" href="agendar.php?servico=<?= urlencode($s['nome']) ?>">Agendar →</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require 'rodape.php'; ?>
