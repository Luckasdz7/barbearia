<?php
class Barbeiro
{
    public static function listar()
    {
        return conexao()->query('SELECT * FROM barbeiros ORDER BY id')->fetchAll();
    }
}
