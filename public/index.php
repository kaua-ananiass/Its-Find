<?php

declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

// Cada rota aceita somente os métodos necessários à sua ação.
$rotas = [
    '' => ['GET'],
    'nova' => ['GET', 'POST'],
    'login' => ['GET', 'POST'],
    'gestao' => ['GET'],
    'editar' => ['GET', 'POST'],
    'excluir' => ['POST'],
    'sair' => ['POST'],
];

$rota = $_GET['r'] ?? '';
if (!is_string($rota) || !isset($rotas[$rota])) {
    abortar(404, 'Página não encontrada.');
}

if (!in_array($_SERVER['REQUEST_METHOD'], $rotas[$rota], true)) {
    header('Allow: ' . implode(', ', $rotas[$rota]));
    abortar(405, 'Método não permitido.');
}

try {
    if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 7 * 1024 * 1024) {
        abortar(413, 'Escolha uma foto de até 5 MB.');
    }

    $conexao = Database::conectar();
    $publicacaoController = new PublicacaoController($conexao);
    $gestaoController = new GestaoController($conexao);

    switch ($rota) {
        case 'nova':
            $publicacaoController->nova();
            break;
        case 'login':
            $gestaoController->entrar();
            break;
        case 'gestao':
            $gestaoController->painel();
            break;
        case 'editar':
            $gestaoController->editar();
            break;
        case 'excluir':
            $gestaoController->excluir();
            break;
        case 'sair':
            $gestaoController->sair();
            break;
        default:
            $publicacaoController->mural();
    }
} catch (Throwable $erro) {
    error_log((string) $erro);
    abortar(500, 'Não foi possível concluir a operação. Confira a conexão com o banco de dados.');
}
