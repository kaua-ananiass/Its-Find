<?php

// Usado somente pelo servidor nativo do PHP. O MAMP abre index.php diretamente.
$caminhoRequisitado = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$acessandoUpload = preg_match('~^/uploads/~i', $caminhoRequisitado);
$nomeUploadValido = preg_match('~^/uploads/[a-f0-9]{32}\.jpg$~', $caminhoRequisitado);

if ($acessandoUpload && !$nomeUploadValido) {
    http_response_code(404);
    exit;
}

$arquivoSolicitado = realpath(__DIR__ . rawurldecode($caminhoRequisitado));
$pastaPublica = __DIR__ . DIRECTORY_SEPARATOR;

// Arquivos estáticos são entregues pelo próprio servidor, sem passar pelo MVC.
if ($caminhoRequisitado !== '/' && $arquivoSolicitado) {
    $dentroDaPastaPublica = str_starts_with($arquivoSolicitado, $pastaPublica);
    $extensaoPermitida = preg_match('/\.(css|js|ttf|woff2|jpg|jpeg|png|webp|ico|svg)$/i', $arquivoSolicitado);

    if ($dentroDaPastaPublica && is_file($arquivoSolicitado) && $extensaoPermitida) {
        return false;
    }
}

if (!in_array($caminhoRequisitado, ['/', '/index.php'], true)) {
    require dirname(__DIR__) . '/app/bootstrap.php';
    abortar(404, 'Página não encontrada.');
}

require __DIR__ . '/index.php';
