<?php

// SQL do cadastro de categorias.
class CategoriaDAO
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function listar(): array
    {
        $sql = "SELECT id, nome FROM categorias WHERE status = 'ativo' ORDER BY nome";
        $consulta = $this->conexao->query($sql);
        return $consulta->fetchAll();
    }

    public function existe(int $id): bool
    {
        $sql = "SELECT id FROM categorias WHERE id = :id AND status = 'ativo'";
        // Prepara o SQL: os valores serão enviados separadamente no execute.
        $consulta = $this->conexao->prepare($sql);
        $consulta->execute(['id' => $id]);
        return $consulta->fetch() !== false;
    }
}
