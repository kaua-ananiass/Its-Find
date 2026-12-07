<section class="login-gestao">
    <a class="link-voltar" href="<?= escapar(url()) ?>"><?= icone('voltar') ?> Voltar ao mural</a>
    <h1>Entrar na gestão</h1>
    <p>Use sua conta para gerenciar os objetos do mural.</p>

    <?php if ($erros): ?>
        <div class="erros-formulario" role="alert">
            <?php foreach ($erros as $erro): ?>
                <p><?= escapar($erro) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= escapar(url('login')) ?>" class="formulario-login">
        <?= campoCsrf() ?>
        <label>
            E-mail
            <input type="email" name="email" required maxlength="190" autocomplete="username" value="<?= escapar($email) ?>">
        </label>
        <label>
            Senha
            <input type="password" name="senha" required autocomplete="current-password">
        </label>
        <button class="botao-adicionar" type="submit">Entrar <?= icone('seta') ?></button>
    </form>
</section>
