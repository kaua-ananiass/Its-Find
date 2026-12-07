<?php

// DAO: reúne as consultas e alterações da tabela publicacoes.
class PublicacaoDAO
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function listarCartas(string $busca = '', string $tipo = ''): array
    {
        // JOIN liga as tabelas pelos IDs. WHERE esconde as publicações inativas.
        $sql = "SELECT
                    publicacoes.*,
                    publicacoes.nome_responsavel AS responsavel,
                    categorias.nome AS categoria,
                    locais.nome AS local
                FROM publicacoes
                INNER JOIN categorias ON publicacoes.id_categoria = categorias.id
                INNER JOIN locais ON publicacoes.id_local = locais.id
                WHERE publicacoes.status <> 'inativo'";

        $parametros = [];

        if ($busca !== '') {
            $sql .= ' AND publicacoes.titulo LIKE :busca';
            // Os % permitem encontrar o texto em qualquer parte do título.
            $parametros['busca'] = '%' . $busca . '%';
        }

        // Só aplica o filtro se o tipo for uma das duas opções permitidas.
        if (in_array($tipo, ['perdido', 'encontrado'], true)) {
            $sql .= ' AND publicacoes.tipo = :tipo';
            $parametros['tipo'] = $tipo;
        }

        $sql .= ' ORDER BY publicacoes.criado_em DESC, publicacoes.id DESC';
        $consulta = $this->conexao->prepare($sql);
        // Executa a consulta com os filtros, mantendo os valores separados do SQL.
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function criar(array $dados): int
    {
        // Os nomes após : são espaços reservados para os valores do formulário.
        $sql = "INSERT INTO publicacoes (
                    nome_responsavel, id_categoria, id_local, titulo,
                    descricao, tipo, foto, tipo_contato, contato, data_ocorrencia
                ) VALUES (
                    :nome_responsavel, :id_categoria, :id_local, :titulo,
                    :descricao, :tipo, :foto, :tipo_contato, :contato, :data_ocorrencia
                )";

        $consulta = $this->conexao->prepare($sql);
        $consulta->execute([
            'nome_responsavel' => $dados['nome_responsavel'],
            'id_categoria' => $dados['id_categoria'],
            'id_local' => $dados['id_local'],
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'],
            'tipo' => $dados['tipo'],
            'foto' => $dados['foto'],
            'tipo_contato' => $dados['tipo_contato'],
            'contato' => $dados['contato'],
            'data_ocorrencia' => $dados['data_ocorrencia'],
        ]);

        return (int) $this->conexao->lastInsertId();
    }

    // A gestão precisa ver todas as publicações, inclusive as inativas.
    public function listarParaGestao(): array
    {
        $sql = 'SELECT id, titulo, tipo, status, nome_responsavel FROM publicacoes ORDER BY id DESC';
        return $this->conexao->query($sql)->fetchAll();
    }

    public function buscarPorId(int $id): array|false
    {
        $sql = 'SELECT * FROM publicacoes WHERE id = :id';
        $consulta = $this->conexao->prepare($sql);
        $consulta->execute(['id' => $id]);
        return $consulta->fetch();
    }

    public function atualizar(int $id, array $dados): void
    {
        // SET define os novos valores; WHERE limita a alteração ao ID escolhido.
        $sql = "UPDATE publicacoes SET
                    nome_responsavel = :nome_responsavel,
                    id_categoria = :id_categoria,
                    id_local = :id_local,
                    titulo = :titulo,
                    descricao = :descricao,
                    tipo = :tipo,
                    foto = :foto,
                    tipo_contato = :tipo_contato,
                    contato = :contato,
                    data_ocorrencia = :data_ocorrencia,
                    status = :status
                WHERE id = :id";

        $consulta = $this->conexao->prepare($sql);
        $consulta->execute([
            'id' => $id,
            'nome_responsavel' => $dados['nome_responsavel'],
            'id_categoria' => $dados['id_categoria'],
            'id_local' => $dados['id_local'],
            'titulo' => $dados['titulo'],
            'descricao' => $dados['descricao'],
            'tipo' => $dados['tipo'],
            'foto' => $dados['foto'],
            'tipo_contato' => $dados['tipo_contato'],
            'contato' => $dados['contato'],
            'data_ocorrencia' => $dados['data_ocorrencia'],
            'status' => $dados['status'],
        ]);
    }

    public function excluir(int $id): void
    {
        // WHERE evita que a exclusão atinja todos os registros.
        $sql = 'DELETE FROM publicacoes WHERE id = :id';
        $consulta = $this->conexao->prepare($sql);
        $consulta->execute(['id' => $id]);
    }

}
