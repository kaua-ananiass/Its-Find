<?php

// PDO é a conexão entre o PHP e o MySQL.
// Host, porta e credenciais ficam em app/configuracao.php.
class Database
{
    public static function conectar(): PDO
    {
        $host = config('db_host');
        $porta = config('db_port');
        $banco = config('db_nome');
        $usuario = config('db_usuario');
        $senha = config('db_senha');

        $endereco = "mysql:host=$host;port=$porta;dbname=$banco;charset=utf8mb4";
        $conexao = new PDO($endereco, $usuario, $senha);

        // Erros viram exceções, e cada linha consultada vira um array associativo.
        $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conexao->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $conexao->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        return $conexao;
    }
}
