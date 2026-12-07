<section class="pagina-gestao">
    <div class="gestao-cabecalho">
        <div>
            <h1>Gestão de objetos</h1>
            <p>Olá, <?= escapar($usuario['nome']) ?>. Confira os objetos, edite os dados ou remova publicações quando necessário.</p>
        </div>
        <a class="link-voltar" href="<?= escapar(url()) ?>">Ver mural <?= icone('seta') ?></a>
    </div>

    <?php if (isset($_SESSION['flash'])): ?>
        <?php
        $aviso = $_SESSION['flash'];
        unset($_SESSION['flash']);
        ?>
        <p class="feedback" role="status"><?= escapar($aviso['mensagem']) ?></p>
    <?php endif; ?>

    <div class="tabela-gestao">
        <table>
            <thead>
                <tr>
                    <th>Objeto</th>
                    <th>Responsável</th>
                    <th>Tipo</th>
                    <th>Situação</th>
                    <th>Ação</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($publicacoes as $publicacao): ?>
                    <tr>
                        <td><?= escapar($publicacao['titulo']) ?></td>
                        <td><?= escapar($publicacao['nome_responsavel']) ?></td>
                        <td><?= escapar(Publicacao::TIPOS[$publicacao['tipo']]) ?></td>
                        <td><?= escapar(Publicacao::STATUS[$publicacao['status']]) ?></td>
                        <td>
                            <div class="acoes-gestao">
                                <a class="botao-editar" href="<?= escapar(url('editar', ['id' => $publicacao['id']])) ?>" aria-label="Editar <?= escapar($publicacao['titulo']) ?>">Editar</a>
                                <form method="post" action="<?= escapar(url('excluir')) ?>" data-confirmar-exclusao>
                                    <?= campoCsrf() ?>
                                    <input type="hidden" name="id" value="<?= escapar($publicacao['id']) ?>">
                                    <button class="botao-excluir" type="submit" aria-label="Excluir <?= escapar($publicacao['titulo']) ?>">Excluir</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$publicacoes): ?>
                    <tr><td colspan="5">Nenhum objeto cadastrado.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
