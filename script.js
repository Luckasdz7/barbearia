const abas = document.querySelectorAll('[data-aba]');

abas.forEach(function (botao) {
    botao.addEventListener('click', function () {
        abas.forEach(function (outro) {
            const ativa = outro === botao;
            outro.setAttribute('aria-pressed', ativa);
            document.getElementById(outro.dataset.aba).hidden = !ativa;
        });
    });
});

document.querySelectorAll('.form-cancelar').forEach(function (form) {
    form.addEventListener('submit', function (evento) {
        if (!confirm('Cancelar este horário?')) {
            evento.preventDefault();
        }
    });
});

const formAgendar = document.getElementById('form-agendar');

if (formAgendar) {
    const semanas = document.querySelectorAll('.semana');
    const anterior = document.getElementById('semana-anterior');
    const proxima = document.getElementById('proxima-semana');
    const avisoHora = document.getElementById('aviso-hora');
    const horas = document.querySelectorAll('input[name="hora"]');
    let semanaAtual = 0;
    let ultimaBusca = 0;

    function marcado(nome) {
        return formAgendar.querySelector('input[name="' + nome + '"]:checked');
    }

    function mostrarSemana(numero) {
        semanaAtual = numero;
        semanas.forEach(function (semana, i) {
            semana.hidden = i !== numero;
        });
        anterior.disabled = numero === 0;
        proxima.disabled = numero === semanas.length - 1;
    }

    function atualizarResumo() {
        let completo = true;

        ['barbeiro', 'servico', 'data', 'hora'].forEach(function (nome) {
            const opcao = marcado(nome);
            const texto = document.getElementById('resumo-' + nome);
            texto.textContent = opcao ? opcao.dataset.texto : 'A escolher';
            texto.classList.toggle('escolhido', opcao !== null);
            if (!opcao) {
                completo = false;
            }
        });

        const servico = marcado('servico');
        document.getElementById('resumo-preco').textContent = servico ? servico.dataset.preco : 'R$ 0,00';

        document.getElementById('confirmar').disabled = !completo;
        document.getElementById('poste-resumo').classList.toggle('girando', completo);
    }

    async function buscarHorarios() {
        const barbeiro = marcado('barbeiro');
        const data = marcado('data');
        const horaAntes = marcado('hora') ? marcado('hora').value : null;

        horas.forEach(function (hora) {
            hora.disabled = true;
            hora.checked = false;
        });

        if (!barbeiro || !data) {
            return;
        }

        const estaBusca = ++ultimaBusca;
        avisoHora.textContent = 'Buscando horários livres...';

        try {
            const resposta = await fetch('index.php?pagina=horarios&barbeiro=' + barbeiro.value + '&data=' + data.value);
            const livres = await resposta.json();
            if (estaBusca !== ultimaBusca) {
                return;
            }

            horas.forEach(function (hora) {
                hora.disabled = !livres.includes(hora.value);
                hora.checked = !hora.disabled && hora.value === horaAntes;
            });

            if (livres.length === 0) {
                avisoHora.textContent = 'Não há horário livre neste dia. Escolha outro dia ou outro barbeiro.';
            } else if (livres.length < horas.length) {
                avisoHora.textContent = 'Os horários riscados já foram ocupados ou já passaram.';
            } else {
                avisoHora.textContent = 'Todos os horários estão livres.';
            }
        } catch (erro) {
            if (estaBusca === ultimaBusca) {
                avisoHora.textContent = 'Não deu para buscar os horários. Recarregue a página e tente de novo.';
            }
        }

        atualizarResumo();
    }

    anterior.addEventListener('click', function () {
        mostrarSemana(semanaAtual - 1);
    });

    proxima.addEventListener('click', function () {
        mostrarSemana(semanaAtual + 1);
    });

    formAgendar.addEventListener('change', function (evento) {
        if (evento.target.name === 'barbeiro' || evento.target.name === 'data') {
            buscarHorarios();
        }
        atualizarResumo();
    });

    mostrarSemana(0);
    buscarHorarios();
    atualizarResumo();
}
