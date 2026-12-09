<?php
date_default_timezone_set('America/Sao_Paulo');

require 'config/conexao.php';
require 'config/funcoes.php';
require 'models/Cliente.php';
require 'models/Barbeiro.php';
require 'models/Servico.php';
require 'models/Agendamento.php';
require 'controllers/ClienteController.php';
require 'controllers/AgendamentoController.php';

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

$rotas = [
    'login'         => ['ClienteController', 'telaLogin', 'GET', false],
    'entrar'        => ['ClienteController', 'entrar', 'POST', false],
    'cadastrar'     => ['ClienteController', 'cadastrar', 'POST', false],
    'sair'          => ['ClienteController', 'sair', 'GET', true],
    'inicio'        => ['AgendamentoController', 'inicio', 'GET', true],
    'agendar'       => ['AgendamentoController', 'telaAgendar', 'GET', true],
    'horarios'      => ['AgendamentoController', 'horariosLivres', 'GET', true],
    'salvar'        => ['AgendamentoController', 'salvar', 'POST', true],
    'meus-horarios' => ['AgendamentoController', 'meusHorarios', 'GET', true],
    'cancelar'      => ['AgendamentoController', 'cancelar', 'POST', true],
];

$logado = isset($_SESSION['cliente_id']);
$inicial = $logado ? 'inicio' : 'login';
$pagina = $_GET['pagina'] ?? $inicial;

if (!is_string($pagina) || !isset($rotas[$pagina])) {
    irPara($inicial);
}

list($controller, $funcao, $metodo, $precisaLogin) = $rotas[$pagina];

if ($precisaLogin !== $logado || $_SERVER['REQUEST_METHOD'] !== $metodo) {
    irPara($inicial);
}

try {
    if ($logado && !Cliente::existe($_SESSION['cliente_id'])) {
        $_SESSION = [];
        irPara('login');
    }

    (new $controller())->$funcao();
} catch (PDOException $erro) {
    http_response_code(500);
    mostrar('erro-banco', ['detalhe' => $erro->getMessage()]);
}
