<?php
require_once 'dados.php';
require_once 'funcoes.php';
$hora = (int) date('G');
$dia = (int) date('w');
$anos = date('Y') - $anoFundacao;
// Escolhe a saudação de acordo com a hora.
if ($hora >= 5 && $hora < 12) {
    $saudacao = 'Bom dia';
} elseif ($hora >= 12 && $hora < 18) {
    $saudacao = 'Boa tarde';
} else {
    $saudacao = 'Boa noite';
}
$aberto = $dia != 0 && $hora >= 8 && $hora < 18;
$clima = buscarJson('https://api.open-meteo.com/v1/forecast?latitude=-23.55&longitude=-46.63&current=temperature_2m');
$temperatura = $clima['current']['temperature_2m'] ?? null;
$titulo = 'Início';
require 'cabecalho.php';
?>
<main>
    <section class="hero">
        <div class="container hero-grid">
            <div>
                <span class="selo <?= $aberto ? 'aberto' : 'fechado' ?>"><?= $aberto ? 'Aberto agora' : 'Fechado agora' ?></span>
                <p class="sobretitulo">CARINHO EM CADA DETALHE</p>
                <h1><?= $saudacao ?>! Quem ama, cuida.</h1>
                <p>Banho, tosa, saúde e hospedagem. Tudo o que seu pet precisa, em um só lugar.</p>
                <a class="btn" href="agendar.php">Agendar atendimento</a>
                <p class="clima"><?= $temperatura !== null ? 'São Paulo: ' . round($temperatura) . ' °C' : 'Temperatura indisponível no momento.' ?></p>
            </div>
            <img src="pet.svg" alt="Ilustração de um cachorro com coleira verde">
        </div>
    </section>
    <section class="container secao">
        <p class="destaque-anos">Fundada em <?= $anoFundacao ?> — há <?= $anos ?> anos cuidando de pets.</p>
        <p class="sobretitulo">NOSSO CUIDADO</p>
        <h2>Serviços em destaque</h2>
        <div class="grade">
            <?php foreach (array_slice($servicos, 0, 3) as $s): ?>
                <article class="servico">
                    <span class="icone"><?= e($s['icone']) ?></span>
                    <span class="categoria"><?= e($s['categoria']) ?></span>
                    <h3><?= e($s['nome']) ?></h3>
                    <p><?= e($s['descricao']) ?></p>
                    <p class="preco"><?= formatarPreco($s['preco']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <p><a class="link" href="servicos.php">Conheça todos os serviços →</a></p>
    </section>
</main>
<?php require 'rodape.php'; ?>
