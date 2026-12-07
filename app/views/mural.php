<header class="introducao">
    <p class="nome-sistema"><?= escapar(config('app_nome')) ?></p>
    <p class="campus">IF Goiano <span aria-hidden="true">/</span> Campus Catalão</p>
    <h1>Perdeu? <span>A gente reencontra.</span></h1>
    <p class="subtitulo">Achados e perdidos da nossa comunidade. Clique em uma carta para descobrir mais.</p>
</header>

<?php if (isset($_SESSION['flash'])): ?>
    <?php
    $aviso = $_SESSION['flash'];
    unset($_SESSION['flash']);
    ?>
    <p class="feedback" role="status">
        <?= icone('check') ?> <?= escapar($aviso['mensagem']) ?>
    </p>
<?php endif; ?>

<?php if ($erros): ?>
    <div class="erros-formulario" role="alert">
        <strong>Confira sua carta antes de publicar:</strong>
        <ul>
            <?php foreach ($erros as $erro): ?>
                <li><?= escapar($erro) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="get" action="/index.php" class="filtro-mural" aria-label="Buscar e filtrar objetos">
    <label class="busca-objeto">
        <span class="sr-only">Nome do objeto</span>
        <?= icone('busca') ?>
        <input type="search" name="busca" maxlength="100" value="<?= escapar($busca) ?>" placeholder="Buscar pelo nome do objeto">
    </label>
    <label>
        <span class="sr-only">Tipo do objeto</span>
        <select name="tipo">
            <option value="">Todos os objetos</option>
            <option value="encontrado"<?= selecionado($tipoFiltro, 'encontrado') ?>>Encontrados</option>
            <option value="perdido"<?= selecionado($tipoFiltro, 'perdido') ?>>Perdidos</option>
        </select>
    </label>
    <button class="botao-adicionar" type="submit">Buscar</button>
    <?php if ($busca !== '' || $tipoFiltro !== ''): ?>
        <a class="limpar-filtros" href="<?= escapar(url()) ?>">Limpar</a>
    <?php endif; ?>
</form>

<section class="grade-cartas" aria-label="Cartas de objetos perdidos e encontrados">
    <?php require RAIZ . '/app/views/adicionar.php'; ?>

    <?php foreach ($publicacoes as $publicacao): ?>
        <?php require RAIZ . '/app/views/card.php'; ?>
    <?php endforeach; ?>
</section>

<noscript>
    <p class="aviso">Ative o JavaScript para virar as cartas. As informações também estão disponíveis abaixo de cada foto.</p>
</noscript>

<?php if (!$publicacoes): ?>
    <p class="estado-vazio">Nenhum objeto encontrado. Experimente outro nome ou limpe os filtros.</p>
<?php endif; ?>
