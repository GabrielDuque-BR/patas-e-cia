<?php
// Usado apenas ao rodar o site com o servidor local do PHP.
$caminho = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
// Não deixa abrir os arquivos de agendamentos e mensagens pelo endereço.
if ($caminho === '/dados' || strpos($caminho, '/dados/') === 0) {
    http_response_code(403);
    exit('Acesso restrito.');
}
// As outras páginas abrem normalmente.
return false;
