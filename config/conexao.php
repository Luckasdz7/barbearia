<?php
const DB_HOST    = '127.0.0.1';
const DB_PORTA   = '3306';
const DB_NOME    = 'barbearia';
const DB_USUARIO = 'root';
const DB_SENHA   = '';

function conexao()
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = abrirConexao(';dbname=' . DB_NOME);
        } catch (PDOException $erro) {
            if ($erro->getCode() != 1049) {
                throw $erro;
            }
            abrirConexao('')->exec(file_get_contents(__DIR__ . '/../banco.sql'));
            $pdo = abrirConexao(';dbname=' . DB_NOME);
        }
    }

    return $pdo;
}

function abrirConexao($banco)
{
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORTA . ';charset=utf8mb4' . $banco;

    return new PDO($dsn, DB_USUARIO, DB_SENHA, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}
