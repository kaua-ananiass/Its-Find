<?php

// Controller: recebe o formulário, valida os dados e chama os DAOs.
class PublicacaoController
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    public function mural(array $erros = [], ?array $dados = null, bool $abrirFormulario = false): void
    {
        if ($dados === null) {
            $dados = [
                'nome_responsavel' => '',
                'tipo' => 'encontrado',
                'titulo' => '',
                'descricao' => '',
                'id_categoria' => '',
                'id_local' => '',
                'data_ocorrencia' => date('Y-m-d'),
                'tipo_contato' => 'whatsapp',
                'contato' => '',
            ];
        }

        $busca = is_string($_GET['busca'] ?? null) ? trim($_GET['busca']) : '';
        $busca = mb_substr($busca, 0, 100);
        $tipoFiltro = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : '';

        if (!in_array($tipoFiltro, ['perdido', 'encontrado'], true)) {
            $tipoFiltro = '';
        }

        $publicacaoDAO = new PublicacaoDAO($this->conexao);
        $categoriaDAO = new CategoriaDAO($this->conexao);
        $localDAO = new LocalDAO($this->conexao);

        renderizar('mural', [
            'titulo' => config('app_nome'),
            'publicacoes' => $publicacaoDAO->listarCartas($busca, $tipoFiltro),
            'busca' => $busca,
            'tipoFiltro' => $tipoFiltro,
            'categorias' => $categoriaDAO->listar(),
            'locais' => $localDAO->listar(),
            'dados' => $dados,
            'erros' => $erros,
            'abrirFormulario' => $abrirFormulario,
        ]);
    }

    public function nova(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'GET') {
            $this->mural([], null, true);
            return;
        }

        conferirCsrf();

        // 1. Recebe os campos do formulário.
        $dados = [
            'nome_responsavel' => campoPost('nome_responsavel'),
            'tipo' => campoPost('tipo'),
            'titulo' => campoPost('titulo'),
            'descricao' => campoPost('descricao'),
            'id_categoria' => campoPost('id_categoria'),
            'id_local' => campoPost('id_local'),
            'data_ocorrencia' => campoPost('data_ocorrencia'),
            'tipo_contato' => campoPost('tipo_contato'),
            'contato' => campoPost('contato'),
        ];

        if ($dados['tipo_contato'] === 'whatsapp') {
            $dados['contato'] = preg_replace('/[^0-9]/', '', $dados['contato']);
        }

        // 2. Verifica os textos, a data e o contato.
        $erros = Publicacao::validar($dados);

        // 3. Confere se os IDs escolhidos realmente existem no banco.
        $categoriaDAO = new CategoriaDAO($this->conexao);
        $localDAO = new LocalDAO($this->conexao);
        if (!$categoriaDAO->existe((int) $dados['id_categoria'])) {
            $erros[] = 'Selecione uma categoria disponível.';
        }
        if (!$localDAO->existe((int) $dados['id_local'])) {
            $erros[] = 'Selecione um local disponível.';
        }

        // 4. Valida e salva a fotografia.
        $foto = null;
        if (empty($erros)) {
            try {
                $foto = Upload::salvar($_FILES['foto'] ?? null, true);
            } catch (InvalidArgumentException $erro) {
                $erros[] = $erro->getMessage();
            }
        }

        if (!empty($erros)) {
            http_response_code(422);
            $this->mural($erros, $dados, true);
            return;
        }

        // 5. O DAO grava os dados; a foto é removida se a gravação falhar.
        $dados['foto'] = $foto;
        $publicacaoDAO = new PublicacaoDAO($this->conexao);
        try {
            $publicacaoDAO->criar($dados);
        } catch (Throwable $erro) {
            Upload::remover($foto);
            throw $erro;
        }

        guardarMensagem('Objeto adicionado! Ele já está no mural.');
        redirecionar();
    }
}
