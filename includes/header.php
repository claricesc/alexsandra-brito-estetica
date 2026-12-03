<?php
$pageTitle = $pageTitle ?? 'Alexsandra Brito Estética e Massoterapia';
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Agende seu momento de cuidado na Alexsandra Brito Estética e Massoterapia.">
    <title><?= htmlspecialchars($pageTitle) ?> | Alexsandra Brito Estética</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a class="brand" href="index.php" aria-label="Alexsandra Brito Estética - início">
            <span class="brand-mark">AB</span>
            <span class="brand-name">ALEXANDRA BRITO <small>ESTÉTICA & MASSOTERAPIA</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Abrir menu" aria-expanded="false">☰</button>
        <nav class="main-nav">
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Início</a>
            <a class="<?= $currentPage === 'servicos.php' ? 'active' : '' ?>" href="servicos.php">Serviços</a>
            <a class="<?= $currentPage === 'agendar.php' ? 'active' : '' ?>" href="agendar.php">Agendar</a>
            <a class="<?= $currentPage === 'consultar.php' ? 'active' : '' ?>" href="consultar.php">Consultar agendamento</a>
        </nav>
    </div>
</header>
<main>
