<?php

class GestaoController
{
    private PDO $conexao;

    public function __construct(PDO $conexao)
    {
        $this->conexao = $conexao;
    }

    // Toda ação de gestão confere a sessão e se a conta ainda existe no banco.
    private function exigirLogin(): array
    {
        $usuarioDAO = new UsuarioDAO($this->conexao);
        $idUsuario = (int) ($_SESSION['usuario_id'] ?? 0);
        $usuario = $usuarioDAO->buscarPorId($idUsuario);

        if (!$usuario) {
            unset($_SESSION['usuario_id']);
            redirecionar('login');
        }

        return $usuario;
    }

    public function entrar(): void
    {
        $erros = [];
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            conferirCsrf();
            $email = mb_strtolower(campoPost('email'));
            $senha = is_string($_POST['senha'] ?? null) ? $_POST['senha'] : '';

            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190 || $senha === '') {
                $erros[] = 'Informe um e-mail válido e sua senha.';
            } else {
                $usuarioDAO = new UsuarioDAO($this->conexao);
                $usuario = $usuarioDAO->buscarPorEmail($email);

                // Compara a senha digitada com o hash salvo no banco.
                if (!$usuario || !password_verify($senha, $usuario['senha'])) {
                    $erros[] = 'E-mail ou senha incorretos.';
                } else {
                    session_regenerate_id(true);
                    $_SESSION['usuario_id'] = $usuario['id'];
                    $_SESSION['csrf'] = bin2hex(random_bytes(32));
                    redirecionar('gestao');
                }
            }
        }

        renderizar('login', [
            'titulo' => 'Entrar na gestão',
            'erros' => $erros,
            'email' => $email,
        ]);
    }

    public function painel(): void
    {
        $usuario = $this->exigirLogin();
        $publicacaoDAO = new PublicacaoDAO($this->conexao);

        renderizar('gestao', [
            'titulo' => 'Gestão de objetos',
            'usuario' => $usuario,
            'publicacoes' => $publicacaoDAO->listarParaGestao(),
        ]);
    }

    public function editar(): void
    {
        $this->exigirLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            conferirCsrf();
        }

        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($id === false) {
            abortar(422, 'Informe uma publicação válida.');
        }

        $publicacaoDAO = new PublicacaoDAO($this->conexao);
        $publicacao = $publicacaoDAO->buscarPorId($id);
        if (!$publicacao) {
            abortar(404, 'Publicação não encontrada.');
        }

        $categoriaDAO = new CategoriaDAO($this->conexao);
        $localDAO = new LocalDAO($this->conexao);
        $dados = $publicacao;
        $erros = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dados = [
                'nome_responsavel' => campoPost('nome_responsavel'),
                'titulo' => campoPost('titulo'),
                'descricao' => campoPost('descricao'),
                'tipo' => campoPost('tipo'),
                'id_categoria' => campoPost('id_categoria'),
                'id_local' => campoPost('id_local'),
                'data_ocorrencia' => campoPost('data_ocorrencia'),
                'tipo_contato' => campoPost('tipo_contato'),
                'contato' => campoPost('contato'),
                'status' => campoPost('status'),
            ];

            if ($dados['tipo_contato'] === 'whatsapp') {
                $dados['contato'] = preg_replace('/[^0-9]/', '', $dados['contato']);
            }

            $erros = Publicacao::validar($dados);
            if (!isset(Publicacao::STATUS[$dados['status']])) {
                $erros[] = 'Selecione uma situação válida.';
            }

            $idCategoria = filter_var($dados['id_categoria'], FILTER_VALIDATE_INT);
            $idLocal = filter_var($dados['id_local'], FILTER_VALIDATE_INT);
            if ($idCategoria === false || !$categoriaDAO->existe($idCategoria)) {
                $erros[] = 'Selecione uma categoria disponível.';
            }
            if ($idLocal === false || !$localDAO->existe($idLocal)) {
                $erros[] = 'Selecione um local disponível.';
            }

            // A foto é opcional na edição: se não enviar outra, mantém a atual.
            $fotoNova = null;
            if (empty($erros)) {
                try {
                    $fotoNova = Upload::salvar($_FILES['foto'] ?? null, false);
                } catch (InvalidArgumentException $erro) {
                    $erros[] = $erro->getMessage();
                }
            }

            if (empty($erros)) {
                $dados['foto'] = $fotoNova ?? $publicacao['foto'];
                try {
                    $publicacaoDAO->atualizar($id, $dados);
                } catch (Throwable $erro) {
                    Upload::remover($fotoNova);
                    throw $erro;
                }

                // Apaga a foto antiga somente depois de salvar a troca no banco.
                if ($fotoNova !== null) {
                    Upload::remover($publicacao['foto']);
                }

                guardarMensagem('Publicação atualizada.');
                redirecionar('gestao');
            }

            http_response_code(422);
        }

        renderizar('editar', [
            'titulo' => 'Editar objeto',
            'publicacao' => $publicacao,
            'dados' => $dados,
            'erros' => $erros,
            'categorias' => $categoriaDAO->listar(),
            'locais' => $localDAO->listar(),
        ]);
    }

    public function excluir(): void
    {
        $this->exigirLogin();
        conferirCsrf();
        $id = filter_var(campoPost('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

        if ($id === false) {
            abortar(422, 'Informe uma publicação válida.');
        }

        $publicacaoDAO = new PublicacaoDAO($this->conexao);
        $publicacao = $publicacaoDAO->buscarPorId($id);

        if (!$publicacao) {
            abortar(404, 'Publicação não encontrada.');
        }

        // Primeiro remove o registro; depois remove a foto enviada, se houver.
        $publicacaoDAO->excluir($id);
        Upload::remover($publicacao['foto']);
        guardarMensagem('Publicação excluída.');
        redirecionar('gestao');
    }

    public function sair(): void
    {
        $this->exigirLogin();
        conferirCsrf();
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 3600,
            'path' => $cookie['path'],
            'secure' => $cookie['secure'],
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_destroy();
        redirecionar();
    }
}
