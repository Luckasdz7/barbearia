<?php
class Servico
{
    public static function listar()
    {
        return conexao()->query('SELECT * FROM servicos ORDER BY id')->fetchAll();
    }
}
