<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titulo) ?> | Navalha & Tradição</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
<header class="topo">
    <a class="marca" href="index.php?pagina=inicio">Navalha & Tradição</a>
    <nav>
        <?php foreach (['inicio' => 'Início', 'agendar' => 'Agendar', 'meus-horarios' => 'Meus horários'] as $link => $nome): ?>
            <a href="index.php?pagina=<?= $link ?>" <?= $link === $atual ? 'aria-current="page"' : '' ?>><?= $nome ?></a>
        <?php endforeach; ?>
        <a href="index.php?pagina=sair">Sair</a>
    </nav>
</header>
<main>
<?php if (isset($_SESSION['aviso'])): ?>
    <p class="aviso <?= e($_SESSION['aviso']['tipo']) ?>" role="status"><?= e($_SESSION['aviso']['texto']) ?></p>
    <?php unset($_SESSION['aviso']); ?>
<?php endif; ?>
