<?php

// Escapa textos antes de colocá-los no HTML.
function escapar(mixed $valor): string
{
    return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $rota = '', array $parametros = []): string
{
    $parametrosDaUrl = ['r' => $rota] + $parametros;
    return '/index.php?' . http_build_query($parametrosDaUrl);
}

function redirecionar(string $rota = '', array $parametros = []): void
{
    header('Location: ' . url($rota, $parametros), true, 303);
    exit;
}

// Guarda o aviso para a próxima página, após o redirecionamento.
function guardarMensagem(string $mensagem, string $tipo = 'sucesso'): void
{
    $_SESSION['flash'] = [
        'mensagem' => $mensagem,
        'tipo' => $tipo,
    ];
}

function tokenCsrf(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function campoCsrf(): string
{
    return '<input type="hidden" name="csrf" value="' . escapar(tokenCsrf()) . '">';
}

// O token recebido deve ser igual ao que foi guardado na sessão.
function conferirCsrf(): void
{
    $tokenRecebido = $_POST['csrf'] ?? null;

    if (!is_string($tokenRecebido) || !hash_equals(tokenCsrf(), $tokenRecebido)) {
        abortar(419, 'Sua sessão expirou. Atualize a página e tente novamente.');
    }
}

function renderizar(string $arquivo, array $variaveis = []): void
{
    // As chaves do array viram variáveis disponíveis no arquivo da View.
    extract($variaveis, EXTR_SKIP);
    $titulo = $titulo ?? config('app_nome');

    require RAIZ . '/app/views/cabecalho.php';
    require RAIZ . '/app/views/' . $arquivo . '.php';
    require RAIZ . '/app/views/rodape.php';
}

function abortar(int $codigo, string $mensagem): void
{
    http_response_code($codigo);
    renderizar('erro', [
        'titulo' => 'Algo aconteceu',
        'mensagem' => $mensagem,
        'codigo' => $codigo,
    ]);
    exit;
}

function campoPost(string $nomeCampo): string
{
    $valor = $_POST[$nomeCampo] ?? '';
    return is_string($valor) ? trim($valor) : '';
}

function formatarData(string $data): string
{
    return date('d/m/Y', strtotime($data));
}

function selecionado(mixed $valorAtual, mixed $valorOpcao): string
{
    return (string) $valorAtual === (string) $valorOpcao ? ' selected' : '';
}

function icone(string $nome, string $classe = ''): string
{
    $desenhos = [
        'busca' => '<circle cx="11" cy="11" r="7"/><path d="m16 16 4 4"/>',
        'mais' => '<path d="M12 5v14M5 12h14"/>',
        'seta' => '<path d="M5 12h14m-6-6 6 6-6 6"/>',
        'pin' => '<path d="M20 10c0 6-8 11-8 11S4 16 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/>',
        'calendario' => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18"/>',
        'check' => '<path d="m5 12 4 4L19 6"/>',
        'usuario' => '<circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/>',
        'sair' => '<path d="M9 4H4v16h5m5-12 4 4-4 4m-6-4h10"/>',
        'grade' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>',
        'caixa' => '<path d="m3 7 9-4 9 4v10l-9 4-9-4V7Zm0 0 9 4 9-4m-9 4v10m-4-16 9 4"/>',
        'voltar' => '<path d="M19 12H5m6 6-6-6 6-6"/>',
        'upload' => '<path d="M12 16V3m-5 5 5-5 5 5M4 16v5h16v-5"/>',
        'escudo' => '<path d="m12 3 8 4v6c0 5-8 8-8 8s-8-3-8-8V7l8-4Z"/><path d="m8 12 3 3 5-6"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 6 9 7 9-7"/>',
        'editar' => '<path d="m15 4 5 5M4 20l5-1L21 7l-5-5L4 14v6Z"/>',
        'fechar' => '<path d="m6 6 12 12M6 18 18 6"/>',
        'folha' => '<path d="M20 4c-9-1-16 2-16 9a7 7 0 0 0 7 7c7 0 10-7 9-16Z"/><path d="m5 19 10-10"/>',
    ];

    $desenho = $desenhos[$nome] ?? $desenhos['caixa'];
    $classeHtml = escapar($classe);

    return '<svg class="icone ' . $classeHtml . '" width="20" height="20"'
        . ' viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"'
        . ' stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        . $desenho . '</svg>';
}

function foto(array $publicacao, string $classe = ''): string
{
    $nomeArquivo = (string) ($publicacao['foto'] ?? '');
    $tituloHtml = escapar($publicacao['titulo']);
    $classeHtml = escapar($classe);

    // As fotos de demonstração estão reunidas em uma imagem, dividida pelo CSS.
    if (preg_match('/^demo:(\d+)$/', $nomeArquivo, $resultado)) {
        $numeroFoto = min(15, (int) $resultado[1]);

        return '<div role="img" aria-label="' . $tituloHtml . '"'
            . ' class="foto foto-demo demo-' . $numeroFoto . ' ' . $classeHtml . '"></div>';
    }

    // Fotos enviadas pelo formulário ficam na pasta uploads.
    $enderecoFoto = escapar('/uploads/' . basename($nomeArquivo));

    return '<img class="foto ' . $classeHtml . '" src="' . $enderecoFoto . '"'
        . ' alt="' . $tituloHtml . '" loading="lazy">';
}
