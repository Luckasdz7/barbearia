<?php mostrar('topo', ['titulo' => 'Início', 'atual' => 'inicio']); ?>

<section class="abertura">
    <div class="abertura-texto">
        <h1>Fala, <?= e(explode(' ', $_SESSION['cliente_nome'])[0]) ?>. Bora dar um trato no visual?</h1>
        <?php if ($proximo): ?>
            <p>Seu próximo horário é <strong><?= e(dataPorExtenso($proximo['data'])) ?>, às <?= e($proximo['hora']) ?></strong>, com <?= e($proximo['barbeiro']) ?>.</p>
        <?php else: ?>
            <p>Você ainda não tem horário marcado. Escolha o barbeiro, o dia e a hora, e é só aparecer.</p>
        <?php endif; ?>
        <a class="botao" href="index.php?pagina=agendar">Agendar horário</a>
    </div>
    <div class="poste" aria-hidden="true"></div>
    <div class="abertura-foto">
        <img src="img/barbearia.jpg" alt="Interior da barbearia, com cadeiras de couro e parede de tijolo verde">
    </div>
</section>

<section class="bloco">
    <h2>Quem vai cuidar de você</h2>
    <div class="barbeiros">
        <?php foreach ($barbeiros as $barbeiro): ?>
            <a class="barbeiro" href="index.php?pagina=agendar&amp;barbeiro=<?= $barbeiro['id'] ?>">
                <img src="img/<?= e($barbeiro['foto']) ?>" alt="">
                <strong><?= e($barbeiro['nome']) ?></strong>
                <span><?= e($barbeiro['especialidade']) ?></span>
                <span class="chamada">Agendar com <?= e(explode(' ', $barbeiro['nome'])[0]) ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="bloco tabela-precos">
    <div>
        <h2>Serviços e preços</h2>
        <p>Técnica tradicional com acabamento de hoje. Na dúvida sobre o corte, peça a opinião do barbeiro na cadeira.</p>
    </div>
    <ul>
        <?php foreach ($servicos as $servico): ?>
            <li>
                <strong><?= e($servico['nome']) ?></strong>
                <span class="valor"><?= preco($servico['preco']) ?></span>
                <span class="descricao"><?= e($servico['descricao']) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<?php mostrar('rodape'); ?>
