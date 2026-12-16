<?php
// Uso no terminal: php gerar-hash.php 'sua-senha'
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Use o terminal.'); }
if (!isset($argv[1])) { exit("Informe uma senha de teste como argumento.\n"); }
echo password_hash($argv[1], PASSWORD_DEFAULT) . PHP_EOL;
