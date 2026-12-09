<?php
mostrar('topo', ['titulo' => 'Agendar', 'atual' => 'agendar']);
$diasCurtos = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$mesesCurtos = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
?>

<h1>Agendar horário</h1>

<form id="form-agendar" class="agendar" action="index.php?pagina=salvar" method="post">
    <div class="escolhas">

        <fieldset>
            <legend>Barbeiro</legend>
            <div class="barbeiros">
                <?php foreach ($barbeiros as $barbeiro): ?>
                    <label class="barbeiro">
                        <input type="radio" name="barbeiro" value="<?= $barbeiro['id'] ?>" data-texto="<?= e($barbeiro['nome']) ?>"
                            <?= $barbeiro['id'] == $barbeiroEscolhido ? 'checked' : '' ?> required>
                        <img src="img/<?= e($barbeiro['foto']) ?>" alt="">
                        <strong><?= e($barbeiro['nome']) ?></strong>
                        <span><?= e($barbeiro['especialidade']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset>
            <legend>Serviço</legend>
            <div class="servicos">
                <?php foreach ($servicos as $servico): ?>
                    <label class="opcao">
                        <input type="radio" name="servico" value="<?= $servico['id'] ?>" data-texto="<?= e($servico['nome']) ?>"
                            data-preco="<?= preco($servico['preco']) ?>" required>
                        <span><?= e($servico['nome']) ?></span>
                        <span class="valor"><?= preco($servico['preco']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <fieldset>
            <legend>Dia</legend>
            <div class="calendario">
                <button type="button" id="semana-anterior" aria-label="Semana anterior">‹</button>
                <div>
                    <?php foreach ($semanas as $i => $dias): ?>
                        <div class="semana" <?= $i > 0 ? 'hidden' : '' ?>>
                            <?php foreach ($dias as $dia): $tempo = strtotime($dia['data']); ?>
                                <label class="opcao dia">
                                    <input type="radio" name="data" value="<?= $dia['data'] ?>" data-texto="<?= e(dataPorExtenso($dia['data'])) ?>"
                                        <?= $dia['aberto'] ? '' : 'disabled' ?> required>
                                    <span><?= $dia['hoje'] ? 'Hoje' : $diasCurtos[date('w', $tempo)] ?></span>
                                    <strong><?= date('d', $tempo) ?></strong>
                                    <span><?= $mesesCurtos[date('n', $tempo) - 1] ?></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="proxima-semana" aria-label="Próxima semana">›</button>
            </div>
        </fieldset>

        <fieldset>
            <legend>Hora</legend>
            <p id="aviso-hora" class="dica" role="status">Escolha o barbeiro e o dia para ver os horários livres.</p>
            <div class="horas">
                <?php foreach ($horarios as $hora): ?>
                    <label class="opcao">
                        <input type="radio" name="hora" value="<?= $hora ?>" data-texto="<?= $hora ?>" disabled required>
                        <span><?= $hora ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>
    </div>

    <aside class="resumo">
        <div class="poste" id="poste-resumo" aria-hidden="true"></div>
        <div>
            <h2>Seu horário</h2>
            <dl>
                <dt>Barbeiro</dt><dd id="resumo-barbeiro">A escolher</dd>
                <dt>Serviço</dt><dd id="resumo-servico">A escolher</dd>
                <dt>Dia</dt><dd id="resumo-data">A escolher</dd>
                <dt>Hora</dt><dd id="resumo-hora">A escolher</dd>
                <dt>Total</dt><dd id="resumo-preco" class="valor">R$ 0,00</dd>
            </dl>
            <button class="botao" type="submit" id="confirmar" disabled>Confirmar horário</button>
            <p class="dica">Você paga na barbearia.</p>
        </div>
    </aside>
</form>

<?php mostrar('rodape'); ?>
