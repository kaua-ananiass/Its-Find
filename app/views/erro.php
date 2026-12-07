<section class="container estado-vazio pagina-erro">
    <span class="eyebrow">ERRO <?= escapar($codigo) ?></span>
    <h1>Não foi possível continuar</h1>
    <p><?= escapar($mensagem) ?></p>
    <a class="botao" href="<?= escapar(url()) ?>">
        Voltar ao mural <?= icone('seta') ?>
    </a>
</section>
