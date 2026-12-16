<?php
session_start();
// Só entra quem fez login.
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
require_once 'dados.php';
require_once 'funcoes.php';
$agendamentos = lerJson('dados/agendamentos.json');
$mensagens = lerJson('dados/mensagens.json');

// Ordena por data e horário.
usort($agendamentos, function($a, $b) {
    return strcmp($a['data'] . $a['horario'], $b['data'] . $b['horario']);
});
$hoje = 0;
foreach ($agendamentos as $a) {
    if ($a['data'] === date('Y-m-d')) {
        $hoje++;
    }
}
$titulo = 'Painel';
require 'cabecalho.php';
?>
<main class="container secao">
    <p class="sobretitulo">GESTÃO DE ATENDIMENTOS</p>
    <div class="linha">
        <h1>Olá, <?= e($_SESSION['usuario']) ?></h1>
        <a class="btn secundario" href="sair.php">Sair</a>
    </div>
    <div class="grade indicadores">
        <div class="cartao">
            <p>Agendamentos</p>
            <strong><?= count($agendamentos) ?></strong>
        </div>
        <div class="cartao">
            <p>Para hoje</p>
            <strong><?= $hoje ?></strong>
        </div>
        <div class="cartao">
            <p>Mensagens</p>
            <strong><?= count($mensagens) ?></strong>
        </div>
    </div>
    <h2>Agenda</h2>
    <div class="tabela">
        <table class="agendamentos">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Hora</th>
                    <th>Pet</th>
                    <th>Tutor</th>
                    <th>Telefone</th>
                    <th>Serviço</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($agendamentos as $a): ?>
                    <tr>
                        <td><?= dataBR($a['data']) ?></td>
                        <td><?= e($a['horario']) ?></td>
                        <td><?= e($a['pet']) ?></td>
                        <td><?= e($a['tutor']) ?></td>
                        <td><?= e($a['telefone']) ?></td>
                        <td><?= e($a['servico']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!$agendamentos): ?>
        <p>Nenhum agendamento registrado.</p>
    <?php endif; ?>
    <h2>Mensagens recebidas</h2>
    <div class="tabela">
        <table class="mensagens">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Assunto</th>
                    <th>Mensagem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mensagens as $m): ?>
                    <tr>
                        <td><?= e($m['nome']) ?></td>
                        <td><?= e($m['email']) ?></td>
                        <td><?= e($m['assunto']) ?></td>
                        <td><?= e($m['mensagem']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php if (!$mensagens): ?>
        <p>Nenhuma mensagem registrada.</p>
    <?php endif; ?>
</main>
<?php require 'rodape.php'; ?>
