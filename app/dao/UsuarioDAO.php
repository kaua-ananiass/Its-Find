<?php

// As contas desta tabela são usadas somente pela área de gestão.
class UsuarioDAO
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    // Busca a conta para o login, incluindo o hash usado para conferir a senha.
    public function buscarPorEmail(string $email): array|false
    {
        $sql = 'SELECT id, nome, email, senha FROM usuarios WHERE email = :email';
        $consulta = $this->conexao->prepare($sql);
        $consulta->execute(['email' => $email]);
        return $consulta->fetch();
    }

    public function buscarPorId(int $id): array|false
    {
        $sql = 'SELECT id, nome, email FROM usuarios WHERE id = :id';
        $consulta = $this->conexao->prepare($sql);
        $consulta->execute(['id' => $id]);
        return $consulta->fetch();
    }
}
