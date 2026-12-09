<?php mostrar('topo', ['titulo' => 'Meus horários', 'atual' => 'meus-horarios']); ?>

<h1>Meus horários</h1>

<?php if (!$agendamentos): ?>
    <p>Você não tem nenhum horário marcado.</p>
<?php else: ?>
    <ul class="lista-horarios">
        <?php foreach ($agendamentos as $agendamento): ?>
            <li>
                <img src="img/<?= e($agendamento['foto']) ?>" alt="">
                <div>
                    <strong><?= e(ucfirst(dataPorExtenso($agendamento['data']))) ?>, às <?= e($agendamento['hora']) ?></strong>
                    <span><?= e($agendamento['servico']) ?> com <?= e($agendamento['barbeiro']) ?></span>
                    <span class="valor"><?= preco($agendamento['preco']) ?></span>
                </div>
                <form class="form-cancelar" action="index.php?pagina=cancelar" method="post">
                    <input type="hidden" name="id" value="<?= $agendamento['id'] ?>">
                    <button class="botao-simples" type="submit">Cancelar horário</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<a class="botao" href="index.php?pagina=agendar"><?= $agendamentos ? 'Agendar outro horário' : 'Agendar horário' ?></a>

<?php mostrar('rodape'); ?>
