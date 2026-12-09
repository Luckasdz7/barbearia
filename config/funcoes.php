<?php
function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function campo($nome)
{
    return isset($_POST[$nome]) && is_string($_POST[$nome]) ? trim($_POST[$nome]) : '';
}

function mostrar($view, $dados = [])
{
    extract($dados);
    require __DIR__ . '/../views/' . $view . '.php';
}

function irPara($pagina)
{
    header('Location: index.php?pagina=' . $pagina);
    exit;
}

function avisar($texto, $tipo = 'sucesso')
{
    $_SESSION['aviso'] = ['texto' => $texto, 'tipo' => $tipo];
}

function preco($valor)
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

function dataPorExtenso($data)
{
    $dias = ['domingo', 'segunda', 'terça', 'quarta', 'quinta', 'sexta', 'sábado'];
    $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho',
              'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
    $tempo = strtotime($data);

    return $dias[date('w', $tempo)] . ', ' . date('j', $tempo) . ' de ' . $meses[date('n', $tempo) - 1];
}
