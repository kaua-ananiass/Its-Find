<?php

declare(strict_types=1);

define('RAIZ', dirname(__DIR__));
date_default_timezone_set('America/Sao_Paulo');

$GLOBALS['config'] = require RAIZ . '/app/configuracao.php';

// Variáveis de ambiente permitem trocar a conexão durante os testes.
foreach ($GLOBALS['config'] as $chave => $valor) {
    $variavelAmbiente = getenv(strtoupper($chave));

    if ($variavelAmbiente !== false) {
        $GLOBALS['config'][$chave] = $variavelAmbiente;
    }
}

function config(string $chave): string
{
    return (string) $GLOBALS['config'][$chave];
}

// Carrega uma classe quando ela é usada pela primeira vez.
spl_autoload_register(function (string $classe): void {
    $pastas = ['app', 'app/models', 'app/dao', 'app/controllers'];

    foreach ($pastas as $pasta) {
        $arquivo = RAIZ . '/' . $pasta . '/' . $classe . '.php';

        if (is_file($arquivo)) {
            require_once $arquivo;
            return;
        }
    }
});

require_once RAIZ . '/app/funcoes.php';

// Comandos de terminal usam as classes, mas não precisam de sessão ou cabeçalhos.
if (PHP_SAPI === 'cli') {
    return;
}

$conexaoSegura = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

// A sessão guarda o login, o token CSRF e as mensagens de confirmação.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('reencontra_sessao');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $conexaoSegura,
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Cache-Control: no-store');

// Autoriza os arquivos do próprio site e a prévia local da foto selecionada.
$politicaDeConteudo = "default-src 'self'; "
    . "img-src 'self' blob:; style-src 'self'; script-src 'self'; font-src 'self'; "
    . "base-uri 'self'; form-action 'self'; frame-ancestors 'none'";

header('Content-Security-Policy: ' . $politicaDeConteudo);
