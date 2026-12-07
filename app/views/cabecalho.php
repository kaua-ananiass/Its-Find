<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#21553d">
    <meta name="description" content="Achados e perdidos do IF Goiano — Campus Catalão. Vire uma carta e descubra os detalhes do objeto.">
    <title><?= escapar($titulo) ?> · IF Goiano</title>
    <link rel="icon" href="/assets/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/assets/app.css?v=edicao-1">
    <script src="/assets/app.js?v=edicao-1" defer></script>
</head>
<body>
    <a class="pular" href="#conteudo">Pular para o conteúdo</a>
    <nav class="menu-gestao" aria-label="Navegação principal">
        <a href="<?= escapar(url()) ?>">Mural de objetos</a>
        <div>
            <?php if (!empty($_SESSION['usuario_id'])): ?>
                <a href="<?= escapar(url('gestao')) ?>">Gerenciar objetos</a>
                <form method="post" action="<?= escapar(url('sair')) ?>">
                    <?= campoCsrf() ?>
                    <button type="submit">Sair</button>
                </form>
            <?php else: ?>
                <a href="<?= escapar(url('login')) ?>"><?= icone('escudo') ?> Área de gestão</a>
            <?php endif; ?>
        </div>
    </nav>
    <main id="conteudo" class="container">
