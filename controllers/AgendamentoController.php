<?php
class AgendamentoController
{
    public function inicio()
    {
        $proximos = Agendamento::proximosDoCliente($_SESSION['cliente_id']);

        mostrar('inicio', [
            'barbeiros' => Barbeiro::listar(),
            'servicos' => Servico::listar(),
            'proximo' => $proximos[0] ?? null,
        ]);
    }

    public function telaAgendar()
    {
        mostrar('agendar', [
            'barbeiros' => Barbeiro::listar(),
            'servicos' => Servico::listar(),
            'semanas' => Agendamento::semanas(),
            'horarios' => Agendamento::HORARIOS,
            'barbeiroEscolhido' => (int) ($_GET['barbeiro'] ?? 0),
        ]);
    }

    public function horariosLivres()
    {
        $data = (string) ($_GET['data'] ?? '');
        $livres = [];
        if (Agendamento::dataValida($data)) {
            $livres = Agendamento::horariosLivres((int) ($_GET['barbeiro'] ?? 0), $_SESSION['cliente_id'], $data);
        }

        header('Content-Type: application/json');
        echo json_encode($livres);
    }

    public function salvar()
    {
        $clienteId = $_SESSION['cliente_id'];
        $barbeiro = $this->acharPorId(Barbeiro::listar(), campo('barbeiro'));
        $servico = $this->acharPorId(Servico::listar(), campo('servico'));
        $data = campo('data');
        $hora = campo('hora');

        if (!$barbeiro || !$servico || !Agendamento::dataValida($data)) {
            avisar('Escolha o barbeiro, o serviço, o dia e a hora.', 'erro');
            irPara('agendar');
        }

        $livre = in_array($hora, Agendamento::horariosLivres($barbeiro['id'], $clienteId, $data), true);

        if ($livre) {
            try {
                Agendamento::salvar($clienteId, $barbeiro['id'], $servico['id'], $data, $hora);
            } catch (PDOException $erro) {
                if ($erro->getCode() != 23000) {
                    throw $erro;
                }
                $livre = false;
            }
        }

        if (!$livre) {
            avisar('Esse horário não está mais livre. Escolha outro.', 'erro');
            irPara('agendar&barbeiro=' . $barbeiro['id']);
        }

        avisar('Horário agendado com ' . $barbeiro['nome'] . ': ' . dataPorExtenso($data) . ', às ' . $hora . '.');
        irPara('meus-horarios');
    }

    public function meusHorarios()
    {
        mostrar('meus-horarios', [
            'agendamentos' => Agendamento::proximosDoCliente($_SESSION['cliente_id']),
        ]);
    }

    public function cancelar()
    {
        if (Agendamento::cancelar((int) campo('id'), $_SESSION['cliente_id'])) {
            avisar('Horário cancelado.');
        } else {
            avisar('Não deu para cancelar: esse horário já passou ou já foi cancelado.', 'erro');
        }
        irPara('meus-horarios');
    }

    private function acharPorId($lista, $id)
    {
        foreach ($lista as $item) {
            if ((string) $item['id'] === $id) {
                return $item;
            }
        }
        return null;
    }
}
