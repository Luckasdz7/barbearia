<?php
class Agendamento
{
    const HORARIOS = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];

    const SEMANAS = 4;

    public static function semanas()
    {
        $hoje = date('Y-m-d');
        $segunda = new DateTime('monday this week');
        $semanas = [];

        while (count($semanas) < self::SEMANAS) {
            $dias = [];
            for ($i = 0; $i < 6; $i++) {
                $data = (clone $segunda)->modify("+$i days")->format('Y-m-d');
                $dias[] = [
                    'data' => $data,
                    'hoje' => $data === $hoje,
                    'aberto' => count(self::horariosQueFaltam($data)) > 0,
                ];
            }
            if (in_array(true, array_column($dias, 'aberto'), true)) {
                $semanas[] = $dias;
            }
            $segunda->modify('+7 days');
        }

        return $semanas;
    }

    private static function horariosQueFaltam($data)
    {
        $agora = date('Y-m-d H:i');
        $faltam = [];
        foreach (self::HORARIOS as $hora) {
            if ("$data $hora" > $agora) {
                $faltam[] = $hora;
            }
        }
        return $faltam;
    }

    public static function dataValida($data)
    {
        foreach (self::semanas() as $dias) {
            foreach ($dias as $dia) {
                if ($dia['data'] === $data) {
                    return $dia['aberto'];
                }
            }
        }
        return false;
    }

    public static function horariosLivres($barbeiroId, $clienteId, $data)
    {
        $sql = conexao()->prepare(
            "SELECT TIME_FORMAT(hora, '%H:%i') FROM agendamentos
             WHERE data = ? AND (barbeiro_id = ? OR cliente_id = ?)"
        );
        $sql->execute([$data, $barbeiroId, $clienteId]);
        $ocupados = $sql->fetchAll(PDO::FETCH_COLUMN);

        return array_values(array_diff(self::horariosQueFaltam($data), $ocupados));
    }

    public static function salvar($clienteId, $barbeiroId, $servicoId, $data, $hora)
    {
        $sql = conexao()->prepare(
            'INSERT INTO agendamentos (cliente_id, barbeiro_id, servico_id, data, hora) VALUES (?, ?, ?, ?, ?)'
        );
        $sql->execute([$clienteId, $barbeiroId, $servicoId, $data, $hora]);
    }

    public static function proximosDoCliente($clienteId)
    {
        $sql = conexao()->prepare(
            "SELECT a.id, a.data, TIME_FORMAT(a.hora, '%H:%i') AS hora,
                    b.nome AS barbeiro, b.foto, s.nome AS servico, s.preco
             FROM agendamentos a
             JOIN barbeiros b ON b.id = a.barbeiro_id
             JOIN servicos s ON s.id = a.servico_id
             WHERE a.cliente_id = ? AND TIMESTAMP(a.data, a.hora) > ?
             ORDER BY a.data, a.hora"
        );
        $sql->execute([$clienteId, date('Y-m-d H:i:s')]);
        return $sql->fetchAll();
    }

    public static function cancelar($id, $clienteId)
    {
        $sql = conexao()->prepare(
            'DELETE FROM agendamentos WHERE id = ? AND cliente_id = ? AND TIMESTAMP(data, hora) > ?'
        );
        $sql->execute([$id, $clienteId, date('Y-m-d H:i:s')]);
        return $sql->rowCount() > 0;
    }
}
