<?php
class ClienteController
{
    public function telaLogin()
    {
        mostrar('login', ['aba' => 'entrar', 'erro' => '', 'dados' => []]);
    }

    public function entrar()
    {
        $email = campo('email');
        $cliente = Cliente::buscarPorEmail($email);

        if (!$cliente || campo('senha') !== $cliente['senha']) {
            mostrar('login', [
                'aba' => 'entrar',
                'erro' => 'E-mail ou senha incorretos. Confira e tente de novo.',
                'dados' => ['email' => $email],
            ]);
            return;
        }

        $this->iniciarSessao($cliente['id'], $cliente['nome']);
    }

    public function cadastrar()
    {
        $nome = campo('nome');
        $email = campo('email');
        $celular = preg_replace('/\D/', '', campo('celular'));
        $senha = campo('senha');

        $erro = '';
        if ($nome === '' || mb_strlen($nome) > 100) {
            $erro = 'Digite seu nome, com até 100 letras.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $erro = 'Digite um e-mail válido, como nome@email.com.';
        } elseif (strlen($celular) < 10 || strlen($celular) > 11) {
            $erro = 'Digite o celular com DDD, como (11) 91234-5678.';
        } elseif (strlen($senha) < 6) {
            $erro = 'A senha precisa ter pelo menos 6 caracteres.';
        } elseif (Cliente::buscarPorEmail($email)) {
            $erro = 'Esse e-mail já tem conta. Use a aba Entrar.';
        }

        if ($erro !== '') {
            mostrar('login', [
                'aba' => 'cadastrar',
                'erro' => $erro,
                'dados' => ['nome' => $nome, 'email' => $email, 'celular' => campo('celular')],
            ]);
            return;
        }

        $id = Cliente::cadastrar($nome, $email, $celular, $senha);
        $this->iniciarSessao($id, $nome);
    }

    public function sair()
    {
        $_SESSION = [];
        session_destroy();
        irPara('login');
    }

    private function iniciarSessao($id, $nome)
    {
        session_regenerate_id(true);
        $_SESSION['cliente_id'] = $id;
        $_SESSION['cliente_nome'] = $nome;
        irPara('inicio');
    }
}
