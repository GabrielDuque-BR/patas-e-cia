<?php
require_once 'dados.php';
require_once 'funcoes.php';

// Guarda os dados do formulário.
$erros = [];
$data = $_POST['data'] ?? $_GET['data'] ?? date('Y-m-d');
$tutor = trim($_POST['tutor'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$pet = trim($_POST['pet'] ?? '');
$servico = $_POST['servico'] ?? $_GET['servico'] ?? '';
$horario = $_POST['horario'] ?? '';
$horarios = [];
for ($h = 8; $h <= 17; $h++) {
    $horarios[] = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
}

// Confere se o dia é válido.
$hoje = date('Y-m-d');
$diaInvalido = false;
if (!dataValida($data)) {
    $erros[] = 'Informe uma data válida.';
    $diaInvalido = true;
} elseif ($data < $hoje) {
    $erros[] = 'A data já passou.';
    $diaInvalido = true;
} elseif (date('w', strtotime($data)) == 0) {
    $erros[] = 'Não atendemos aos domingos.';
    $diaInvalido = true;
}

// Separa os horários ocupados.
$arquivo = 'dados/agendamentos.json';
$agendamentos = lerJson($arquivo);
$ocupados = [];
foreach ($agendamentos as $a) {
    if ($a['data'] === $data) {
        $ocupados[] = $a['horario'];
    }
}

// Confere os dados antes de salvar.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (mb_strlen($tutor) < 3) {
        $erros[] = 'Informe o nome do tutor (mínimo de 3 caracteres).';
    }
    $numeros = preg_replace('/\D/', '', $telefone);
    if (strlen($numeros) < 10 || strlen($numeros) > 11) {
        $erros[] = 'Informe um telefone com 10 ou 11 números.';
    }
    if ($pet === '') {
        $erros[] = 'Informe o nome do pet.';
    }
    // Confere se o serviço escolhido está na lista.
    $servicoValido = false;
    foreach ($servicos as $s) {
        if ($servico === $s['nome']) {
            $servicoValido = true;
        }
    }
    if (!$servicoValido) {
        $erros[] = 'Escolha um serviço válido.';
    }
    if (!in_array($horario, $horarios)) {
        $erros[] = 'Escolha um horário válido.';
    }
    if (in_array($horario, $ocupados)) {
        $erros[] = 'Esse horário já está reservado.';
    }
    // Não deixa marcar um horário que já passou.
    if ($data == $hoje && $horario < date('H:i')) {
        $erros[] = 'Esse horário já passou. Escolha outro horário.';
    }
    // Salva somente se não tiver erros.
    if (count($erros) === 0) {
        $agendamentos[] = [
            'tutor' => $tutor,
            'telefone' => $numeros,
            'pet' => $pet,
            'servico' => $servico,
            'data' => $data,
            'horario' => $horario
        ];
        if (salvarJson($arquivo, $agendamentos)) {
            // Evita repetir o envio ao atualizar.
            header('Location: agendar.php?ok=' . urlencode($pet) . '&data=' . urlencode($data) . '&hora=' . urlencode($horario));
            exit;
        }
        $erros[] = 'Não foi possível gravar o agendamento.';
    }
}
$titulo = 'Agendar';
require 'cabecalho.php';
?>
<main class="container secao">
    <p class="sobretitulo">RESERVE SEU HORÁRIO</p>
    <h1>Agendar atendimento</h1>
    <?php if (isset($_GET['ok'], $_GET['hora']) && dataValida($data) && in_array($_GET['hora'], $horarios)): ?>
        <div class="alerta sucesso">
            Agendamento de <strong><?= e($_GET['ok']) ?></strong> confirmado para <?= dataBR($data) ?> às <?= e($_GET['hora']) ?>.
            <?php $mensagem = 'Olá! Quero confirmar o agendamento de ' . $_GET['ok'] . ' para ' . dataBR($data) . ' às ' . $_GET['hora'] . '.'; ?>
            <p>
                <a class="btn btn-whats" href="https://wa.me/5511940028922?text=<?= e(rawurlencode($mensagem)) ?>" target="_blank" rel="noopener">Confirmar pelo WhatsApp</a>
            </p>
        </div>
    <?php endif; ?>
    <?php if ($erros): ?>
        <div class="alerta erro">
            <strong>Confira os dados:</strong>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= e($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form class="cartao" method="get">
        <h2>1. Escolha o dia</h2>
        <div class="busca">
            <label>
                Data
                <input type="date" name="data" min="<?= $hoje ?>" value="<?= e($data) ?>">
            </label>
            <input type="hidden" name="servico" value="<?= e($servico) ?>">
            <button class="btn secundario">Ver horários</button>
        </div>
    </form>
    <form class="cartao" method="post">
        <input type="hidden" name="data" value="<?= e($data) ?>">
        <h2>2. Escolha um horário</h2>
        <div class="horarios">
            <?php foreach ($horarios as $v): ?>
                <?php
                // Bloqueia horários que não estão disponíveis.
                $ocupado = in_array($v, $ocupados);
                $passou = $data == $hoje && $v < date('H:i');
                $bloqueado = $ocupado || $diaInvalido || $passou;
                ?>
                <label class="horario<?= $bloqueado ? ' ocupado' : '' ?>">
                    <input type="radio" name="horario" value="<?= $v ?>" <?= $bloqueado ? 'disabled' : '' ?> <?= $horario === $v && !$bloqueado ? 'checked' : '' ?>>
                    <?= $v ?>
                </label>
            <?php endforeach; ?>
        </div>
        <h2>3. Informe seus dados</h2>
        <div class="campos">
            <label>
                Nome do tutor
                <input name="tutor" value="<?= e($tutor) ?>">
            </label>
            <label>
                Telefone
                <input type="tel" name="telefone" value="<?= e($telefone) ?>">
            </label>
            <label>
                Nome do pet
                <input name="pet" value="<?= e($pet) ?>">
            </label>
            <label>
                Serviço
                <select name="servico">
                    <option value="">Selecione</option>
                    <?php foreach ($servicos as $s): ?>
                        <option <?= $servico === $s['nome'] ? 'selected' : '' ?>><?= e($s['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>
        <button class="btn" <?= $diaInvalido ? 'disabled' : '' ?>>Confirmar agendamento</button>
    </form>
</main>
<?php require 'rodape.php'; ?>
