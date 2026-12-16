<?php
$caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
// Bloqueia o acesso direto aos registros.
if (preg_match('~^/dados(?:/|$)~', rawurldecode($caminho))) {
    http_response_code(403);
    exit('Acesso restrito.');
}
return false;
