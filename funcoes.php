<?php
// Funções alternativas se o PHP não tiver mbstring.
if (!function_exists('mb_strlen')) {
    function mb_strlen($texto) {
        return preg_match_all('/./us', $texto);
    }
}
if (!function_exists('mb_strtolower')) {
    function mb_strtolower($texto) {
        $maiusculas = ['Á', 'À', 'Â', 'Ã', 'Ä', 'É', 'È', 'Ê', 'Ë', 'Í', 'Ì', 'Î', 'Ï', 'Ó', 'Ò', 'Ô', 'Õ', 'Ö', 'Ú', 'Ù', 'Û', 'Ü', 'Ç'];
        $minusculas = ['á', 'à', 'â', 'ã', 'ä', 'é', 'è', 'ê', 'ë', 'í', 'ì', 'î', 'ï', 'ó', 'ò', 'ô', 'õ', 'ö', 'ú', 'ù', 'û', 'ü', 'ç'];
        return strtolower(str_replace($maiusculas, $minusculas, $texto));
    }
}
// Deixa o texto minúsculo e sem acentos.
function normalizarTexto($texto) {
    $texto = mb_strtolower(trim($texto));
    return str_replace(
        ['á', 'à', 'â', 'ã', 'ä', 'é', 'ê', 'è', 'ë', 'í', 'ì', 'î', 'ï', 'ó', 'ô', 'õ', 'ò', 'ö', 'ú', 'ù', 'û', 'ü', 'ç'],
        ['a', 'a', 'a', 'a', 'a', 'e', 'e', 'e', 'e', 'i', 'i', 'i', 'i', 'o', 'o', 'o', 'o', 'o', 'u', 'u', 'u', 'u', 'c'],
        $texto
    );
}

// Evita que o texto digitado vire código HTML.
function e($texto) {
    return htmlspecialchars((string)$texto, ENT_QUOTES, 'UTF-8');
}
function formatarPreco($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}
// Lê os registros do arquivo.
function lerJson($arquivo) {
    if (!file_exists($arquivo)) {
        return [];
    }
    return json_decode(file_get_contents($arquivo), true) ?? [];
}
function salvarJson($arquivo, $lista) {
    if (!is_dir('dados')) {
        mkdir('dados');
    }
    $json = json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    // LOCK_EX evita que duas gravações escrevam ao mesmo tempo.
    return file_put_contents($arquivo, $json, LOCK_EX) !== false;
}
function buscarJson($url) {
    // Limita a espera da API para o site não ficar travado.
    ini_set('default_socket_timeout', '3');
    $texto = @file_get_contents($url);
    if ($texto === false) {
        return null;
    }
    return json_decode($texto, true);
}
function dataBR($data) {
    return date('d/m/Y', strtotime($data));
}
function dataValida($data) {
    // Confere se a data existe.
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $data)) {
        return false;
    }
    $partes = explode('-', $data);
    return checkdate((int)$partes[1], (int)$partes[2], (int)$partes[0]);
}
function menuBot() {
    return "Olá! Sou a Mel. Como posso ajudar?\n1 - Horário\n2 - Preços\n3 - Endereço\n4 - Agendar";
}
function responder($mensagem, $servicos) {
    $p = normalizarTexto($mensagem);
    // Testa agendar antes de horário.
    if ($p === '4' || str_contains($p, 'agendar')) {
        return 'Acesse Agendar no menu, escolha o dia, horário e serviço.';
    } elseif ($p === '1' || str_contains($p, 'horario')) {
        return 'Funcionamos de segunda a sábado, das 8h às 18h.';
    } elseif ($p === '2' || str_contains($p, 'preco')) {
        $resposta = "Confira nossos preços:\n";
        foreach ($servicos as $s) {
            $resposta .= $s['nome'] . ': ' . formatarPreco($s['preco']) . "\n";
        }
        return $resposta;
    } elseif ($p === '3' || str_contains($p, 'endereco')) {
        return 'Rua das Flores, 120 - São Paulo/SP (endereço fictício do projeto).';
    }
    return "Desculpe, não entendi.\n" . menuBot();
}
