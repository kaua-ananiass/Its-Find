<section class="login-gestao edicao-objeto">
    <a class="link-voltar" href="<?= escapar(url('gestao')) ?>"><?= icone('voltar') ?> Voltar à gestão</a>
    <h1>Editar objeto</h1>
    <p>Atualize as informações e salve as alterações.</p>

    <?php if ($erros): ?>
        <div class="erros-formulario" role="alert">
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?= escapar($erro) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="<?= escapar(url('editar', ['id' => $publicacao['id']])) ?>" enctype="multipart/form-data" class="formulario-login">
        <?= campoCsrf() ?>
        <input type="hidden" name="MAX_FILE_SIZE" value="5242880">

        <label>
            Nome do objeto
            <input name="titulo" required minlength="3" maxlength="100" value="<?= escapar($dados['titulo']) ?>">
        </label>

        <div class="campos-edicao">
            <label>
                Tipo
                <select name="tipo">
                    <?php foreach (Publicacao::TIPOS as $tipo => $rotulo): ?>
                        <option value="<?= escapar($tipo) ?>"<?= selecionado($dados['tipo'], $tipo) ?>><?= escapar($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Situação
                <select name="status">
                    <?php foreach (Publicacao::STATUS as $status => $rotulo): ?>
                        <option value="<?= escapar($status) ?>"<?= selecionado($dados['status'], $status) ?>><?= escapar($rotulo) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="campos-edicao">
            <label>
                Categoria
                <select name="id_categoria" required>
                    <?php foreach ($categorias as $categoria): ?>
                        <option value="<?= escapar($categoria['id']) ?>"<?= selecionado($dados['id_categoria'], $categoria['id']) ?>><?= escapar($categoria['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
            <label>
                Local
                <select name="id_local" required>
                    <?php foreach ($locais as $local): ?>
                        <option value="<?= escapar($local['id']) ?>"<?= selecionado($dados['id_local'], $local['id']) ?>><?= escapar($local['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <label>
            Data da ocorrência
            <input type="date" name="data_ocorrencia" required max="<?= date('Y-m-d') ?>" value="<?= escapar($dados['data_ocorrencia']) ?>">
        </label>
        <label>
            Descrição
            <textarea name="descricao" rows="4" required minlength="10" maxlength="3000"><?= escapar($dados['descricao']) ?></textarea>
        </label>
        <label>
            Nome do responsável
            <input name="nome_responsavel" required minlength="3" maxlength="100" value="<?= escapar($dados['nome_responsavel']) ?>">
        </label>

        <div class="campos-edicao">
            <label>
                Contato por
                <select name="tipo_contato">
                    <option value="email"<?= selecionado($dados['tipo_contato'], 'email') ?>>E-mail</option>
                    <option value="whatsapp"<?= selecionado($dados['tipo_contato'], 'whatsapp') ?>>WhatsApp</option>
                </select>
            </label>
            <label>
                Contato
                <input name="contato" required maxlength="190" value="<?= escapar($dados['contato']) ?>">
            </label>
        </div>

        <div class="foto-atual-edicao">
            <p>Foto atual</p>
            <?= foto($publicacao) ?>
        </div>
        <label>
            Trocar foto (opcional)
            <input type="file" name="foto" accept="image/jpeg,image/png,image/webp">
        </label>
        <p class="ajuda">Sem escolher outra imagem, a foto atual será mantida. JPG, PNG ou WEBP até 5 MB.</p>

        <div class="acoes-edicao">
            <a class="link-voltar" href="<?= escapar(url('gestao')) ?>">Cancelar</a>
            <button class="botao-adicionar" type="submit">Salvar alterações <?= icone('check') ?></button>
        </div>
    </form>
</section>
