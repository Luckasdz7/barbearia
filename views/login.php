<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar | Navalha & Tradição</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body class="tela-login">

<div class="foto-login">
    <img src="img/barbearia.jpg" alt="Barbeiro cortando o cabelo de um cliente na barbearia">
    <p>Cortes de respeito, estilo e tradição</p>
</div>

<div class="poste girando" aria-hidden="true"></div>

<main class="area-login">
    <h1>Navalha & Tradição</h1>

    <div class="abas">
        <button type="button" data-aba="entrar" aria-pressed="<?= $aba === 'entrar' ? 'true' : 'false' ?>">Entrar</button>
        <button type="button" data-aba="cadastrar" aria-pressed="<?= $aba === 'cadastrar' ? 'true' : 'false' ?>">Criar conta</button>
    </div>

    <form id="entrar" action="index.php?pagina=entrar" method="post" <?= $aba === 'entrar' ? '' : 'hidden' ?>>
        <?php if ($aba === 'entrar' && $erro): ?>
            <p class="aviso erro" role="alert"><?= e($erro) ?></p>
        <?php endif; ?>

        <label for="entrar-email">E-mail</label>
        <input type="email" id="entrar-email" name="email" value="<?= e($dados['email'] ?? '') ?>" autocomplete="email" required>

        <label for="entrar-senha">Senha</label>
        <input type="password" id="entrar-senha" name="senha" autocomplete="current-password" required>

        <button class="botao" type="submit">Entrar</button>
    </form>

    <form id="cadastrar" action="index.php?pagina=cadastrar" method="post" <?= $aba === 'cadastrar' ? '' : 'hidden' ?>>
        <?php if ($aba === 'cadastrar' && $erro): ?>
            <p class="aviso erro" role="alert"><?= e($erro) ?></p>
        <?php endif; ?>

        <label for="nome">Nome</label>
        <input type="text" id="nome" name="nome" value="<?= e($dados['nome'] ?? '') ?>" maxlength="100" autocomplete="name" required>

        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" value="<?= e($dados['email'] ?? '') ?>" maxlength="150" autocomplete="email" required>

        <label for="celular">Celular com DDD</label>
        <input type="tel" id="celular" name="celular" value="<?= e($dados['celular'] ?? '') ?>" placeholder="(11) 91234-5678" autocomplete="tel-national" required>

        <label for="senha">Senha (6 caracteres ou mais)</label>
        <input type="password" id="senha" name="senha" minlength="6" autocomplete="new-password" required>

        <button class="botao" type="submit">Criar conta</button>
    </form>
</main>

</body>
</html>
