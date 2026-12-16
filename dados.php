<?php
date_default_timezone_set('America/Sao_Paulo');
$nomeLoja = 'Patas & Cia';
$telefoneLoja = '(11) 4002-8922';
$anoFundacao = 2015;
$servicos = [
    ['nome'=>'Banho', 'categoria'=>'Higiene', 'preco'=>45, 'descricao'=>'Banho, secagem e muito carinho.', 'icone'=>'🫧'],
    ['nome'=>'Tosa higiênica', 'categoria'=>'Higiene', 'preco'=>35, 'descricao'=>'Cuidado com patas, barriga e região íntima.', 'icone'=>'✂'],
    ['nome'=>'Banho e tosa completa', 'categoria'=>'Higiene', 'preco'=>90, 'descricao'=>'Higiene completa e pelagem bem cuidada.', 'icone'=>'🐕'],
    ['nome'=>'Consulta veterinária', 'categoria'=>'Saúde', 'preco'=>150, 'descricao'=>'Avaliação e orientação veterinária.', 'icone'=>'♡'],
    ['nome'=>'Vacinação', 'categoria'=>'Saúde', 'preco'=>80, 'descricao'=>'Proteção para todas as fases da vida.', 'icone'=>'✚'],
    ['nome'=>'Hotelzinho (diária)', 'categoria'=>'Hospedagem', 'preco'=>70, 'descricao'=>'Um espaço seguro para descansar e brincar.', 'icone'=>'⌂']
];
// Conta de teste.
$usuarios = ['admin@patasecia.com' => ['nome'=>'Administrador', 'hash'=>'$2y$12$hsnayw9fR5Zn6aMGzxvXEuKoa5Ve97whVzecbLQXA.sfRyoKGx3J2']];
