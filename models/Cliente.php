<?php
class Cliente
{
    public static function buscarPorEmail($email)
    {
        $sql = conexao()->prepare('SELECT * FROM clientes WHERE email = ?');
        $sql->execute([$email]);
        return $sql->fetch();
    }

    public static function existe($id)
    {
        $sql = conexao()->prepare('SELECT COUNT(*) FROM clientes WHERE id = ?');
        $sql->execute([$id]);
        return $sql->fetchColumn() > 0;
    }

    public static function cadastrar($nome, $email, $celular, $senha)
    {
        $sql = conexao()->prepare('INSERT INTO clientes (nome, email, celular, senha) VALUES (?, ?, ?, ?)');
        $sql->execute([$nome, $email, $celular, $senha]);
        return conexao()->lastInsertId();
    }
}
