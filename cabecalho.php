<?php
require_once 'dados.php';
require_once 'funcoes.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? $nomeLoja) ?> | Patas &amp; Cia</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="faixa">Hoje é <?= date('d/m/Y') ?> · Seg a sáb, 8h às 18h · <?= e($telefoneLoja) ?></div>
<header class="topo">
    <div class="container topo-linha">
        <a class="logo" href="index.php">
            <span class="marca">🐾</span>
            <span>patas &amp; cia.<small>CUIDADO ANIMAL</small></span>
        </a>
        <button class="menu-btn" type="button" aria-expanded="false">Menu</button>
        <nav class="menu" aria-label="Menu principal">
            <a href="index.php">Início</a>
            <a href="servicos.php">Serviços</a>
            <a href="agendar.php">Agendar</a>
            <a href="contato.php">Contato</a>
            <a href="atendimento.php">Atendimento</a>
            <a class="menu-admin" href="login.php">Área restrita</a>
        </nav>
    </div>
</header>
