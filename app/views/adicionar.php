<?php

$etapasCriacao = [
    ['O que aconteceu?', 'Primeiro, conte se perdeu ou encontrou.', 'tipo'],
    ['Qual é o objeto?', 'Dê um nome simples à sua carta.', 'titulo'],
    ['Qual a categoria?', 'Escolha o grupo que melhor representa o objeto.', 'categoria'],
    ['Uma foto ajuda', 'Escolha uma imagem para a sua carta.', 'foto'],
    ['Onde aconteceu?', 'Selecione o local no campus.', 'local'],
    ['Em qual dia?', 'Informe a data em que aconteceu.', 'data'],
    ['Conte os detalhes', 'O que ajuda a reconhecer esse objeto?', 'descricao'],
    ['Como você se chama?', 'Quem está publicando esta carta?', 'nome'],
    ['Como conversar?', 'Escolha como prefere receber contato.', 'tipo_contato'],
    ['Qual é seu contato?', 'Informe o número ou e-mail para conversar.', 'contato'],
    ['Sua carta está pronta', 'Confira os detalhes antes de publicar.', 'revisao'],
];
$totalEtapas = count($etapasCriacao);
$totalEtapasFormatado = str_pad((string) $totalEtapas, 2, '0', STR_PAD_LEFT);
?>
<article class="carta carta-criar <?= $abrirFormulario ? 'editando' : '' ?>" id="criar-objeto" data-criacao>
    <a
        class="carta-face carta-convite"
        href="<?= escapar(url('nova')) ?>#criar-objeto"
        data-iniciar-carta
        aria-controls="editor-objeto"
        aria-expanded="<?= $abrirFormulario ? 'true' : 'false' ?>"
        <?= $abrirFormulario ? 'hidden' : '' ?>
    >
        <div class="carta-cabecalho">
            <span class="carta-tipo">Um novo reencontro</span>
            <span class="carta-numero">+</span>
        </div>

        <div class="convite-conteudo">
            <span class="convite-icone" aria-hidden="true"><?= icone('mais') ?></span>
            <h2>Sua próxima carta<br>começa aqui.</h2>
            <p>Uma etapa de cada vez.<br>Um campo por carta, no seu ritmo.</p>
        </div>

        <span class="botao-adicionar convite-botao"><?= icone('mais') ?> Criar objeto</span>
    </a>

    <form
        class="baralho-editor"
        id="editor-objeto"
        method="post"
        action="<?= escapar(url('nova')) ?>"
        enctype="multipart/form-data"
        data-editor
        <?= $abrirFormulario ? 'data-abrir-inicial' : 'hidden' ?>
    >
        <?= campoCsrf() ?>
        <input type="hidden" name="MAX_FILE_SIZE" value="5242880">
        <p class="sr-only" role="status" aria-live="polite" data-progresso-criacao></p>

        <?php foreach ($etapasCriacao as $indice => [$tituloEtapa, $textoEtapa, $chaveEtapa]): ?>
            <?php
            $classeEtapa = $indice === 0 ? 'etapa-ativa' : 'etapa-reserva';
            $numeroEtapa = str_pad((string) ($indice + 1), 2, '0', STR_PAD_LEFT);

            if ($chaveEtapa === 'revisao') {
                $classeEtapa .= ' etapa-revisao';
            }
            ?>
            <section
                class="carta-face etapa-carta <?= escapar($classeEtapa) ?>"
                data-etapa="<?= $indice ?>"
                aria-labelledby="titulo-etapa-<?= $indice ?>"
            >
                <div class="carta-cabecalho" data-arrastar-etapa>
                    <span class="carta-tipo">Montando sua carta</span>
                    <span class="etapa-contador"><?= $numeroEtapa ?> / <?= $totalEtapasFormatado ?></span>
                    <button class="cancelar-carta" type="button" data-cancelar-carta aria-label="Cancelar criação">
                        <?= icone('fechar') ?>
                    </button>
                </div>

                <h2 id="titulo-etapa-<?= $indice ?>"><?= escapar($tituloEtapa) ?></h2>
                <p class="etapa-legenda"><?= escapar($textoEtapa) ?></p>

                <div class="etapa-conteudo formulario-objeto">
                    <?php if ($chaveEtapa === 'tipo'): ?>
                        <label>
                            O que aconteceu?
                            <select name="tipo">
                                <?php foreach (Publicacao::TIPOS as $tipo => $rotulo): ?>
                                    <option value="<?= escapar($tipo) ?>"<?= selecionado($dados['tipo'], $tipo) ?>>
                                        <?= $tipo === 'encontrado' ? 'Encontrei um objeto' : 'Perdi um objeto' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                    <?php elseif ($chaveEtapa === 'titulo'): ?>
                        <label>
                            Nome do objeto
                            <input
                                name="titulo"
                                required
                                minlength="3"
                                maxlength="100"
                                value="<?= escapar($dados['titulo']) ?>"
                                placeholder="Ex.: Garrafa térmica preta"
                            >
                        </label>

                    <?php elseif ($chaveEtapa === 'categoria'): ?>
                        <label>
                            Categoria
                            <select name="id_categoria" required>
                                <option value="">Selecione uma categoria</option>
                                <?php foreach ($categorias as $categoria): ?>
                                    <option
                                        value="<?= escapar($categoria['id']) ?>"
                                        <?= selecionado($dados['id_categoria'], $categoria['id']) ?>
                                    ><?= escapar($categoria['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                    <?php elseif ($chaveEtapa === 'foto'): ?>
                        <label class="carta-imagem foto-escolha">
                            <img class="preview-foto" data-preview alt="Foto do seu objeto" hidden>
                            <span class="foto-convite">
                                <?= icone('upload') ?>
                                <strong>Adicionar foto</strong>
                                <small>JPG, PNG ou WEBP · até 5 MB</small>
                            </span>
                            <span class="foto-trocar">Trocar foto</span>
                            <input
                                type="file"
                                name="foto"
                                required
                                accept="image/jpeg,image/png,image/webp"
                                data-upload
                                aria-label="Escolher foto do objeto"
                            >
                        </label>
                        <p class="ajuda" data-upload-erro role="status">
                            <?= $erros ? 'Selecione sua foto novamente para continuar.' : 'Uma foto nítida facilita reconhecer o objeto.' ?>
                        </p>

                    <?php elseif ($chaveEtapa === 'local'): ?>
                        <label>
                            Local
                            <select name="id_local" required>
                                <option value="">Onde aconteceu?</option>
                                <?php foreach ($locais as $local): ?>
                                    <option
                                        value="<?= escapar($local['id']) ?>"
                                        <?= selecionado($dados['id_local'], $local['id']) ?>
                                    ><?= escapar($local['nome']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>

                    <?php elseif ($chaveEtapa === 'data'): ?>
                        <label>
                            Data da ocorrência
                            <input
                                type="date"
                                name="data_ocorrencia"
                                required
                                max="<?= date('Y-m-d') ?>"
                                value="<?= escapar($dados['data_ocorrencia']) ?>"
                            >
                        </label>

                    <?php elseif ($chaveEtapa === 'descricao'): ?>
                        <label>
                            Descrição
                            <textarea
                                name="descricao"
                                rows="5"
                                required
                                minlength="10"
                                maxlength="3000"
                                placeholder="Cor, características, onde estava… Conte o que ajuda a identificar."
                            ><?= escapar($dados['descricao']) ?></textarea>
                        </label>
                        <p class="ajuda">Não inclua números de documentos ou informações sensíveis.</p>

                    <?php elseif ($chaveEtapa === 'nome'): ?>
                        <label>
                            Seu nome
                            <input
                                name="nome_responsavel"
                                required
                                minlength="3"
                                maxlength="100"
                                autocomplete="name"
                                value="<?= escapar($dados['nome_responsavel']) ?>"
                                placeholder="Quem está publicando?"
                            >
                        </label>

                    <?php elseif ($chaveEtapa === 'tipo_contato'): ?>
                        <label>
                            Contato por
                            <select name="tipo_contato">
                                <option value="whatsapp"<?= selecionado($dados['tipo_contato'], 'whatsapp') ?>>WhatsApp</option>
                                <option value="email"<?= selecionado($dados['tipo_contato'], 'email') ?>>E-mail</option>
                            </select>
                        </label>

                    <?php elseif ($chaveEtapa === 'contato'): ?>
                        <label>
                            Seu contato
                            <input
                                name="contato"
                                required
                                maxlength="190"
                                value="<?= escapar($dados['contato']) ?>"
                                placeholder="Telefone com país e DDD ou e-mail"
                            >
                        </label>
                        <p class="ajuda">Seu nome e contato aparecerão no verso da carta.</p>

                    <?php else: ?>
                        <div class="revisao-carta">
                            <img class="revisao-foto" data-preview alt="Prévia da carta pronta" hidden>
                            <span class="carta-tipo" data-revisao="tipo"></span>
                            <h3 data-revisao="titulo">Seu objeto</h3>
                            <p class="revisao-descricao" data-revisao="descricao"></p>
                            <dl>
                                <div>
                                    <dt>Categoria</dt>
                                    <dd data-revisao="id_categoria"></dd>
                                </div>
                                <div>
                                    <dt>Local e data</dt>
                                    <dd>
                                        <span data-revisao="id_local"></span> ·
                                        <span data-revisao="data_ocorrencia"></span>
                                    </dd>
                                </div>
                                <div>
                                    <dt>Responsável</dt>
                                    <dd data-revisao="nome_responsavel"></dd>
                                </div>
                                <div>
                                    <dt>Contato</dt>
                                    <dd data-revisao="contato"></dd>
                                </div>
                            </dl>
                        </div>
                        <noscript>
                            <p class="ajuda">Confira os dados nas etapas acima antes de publicar.</p>
                        </noscript>
                    <?php endif; ?>
                </div>

                <div class="etapa-pontos" aria-hidden="true">
                    <?php foreach ($etapasCriacao as $ponto => $etapa): ?>
                        <span class="<?= $ponto <= $indice ? 'preenchido' : '' ?>"></span>
                    <?php endforeach; ?>
                </div>

                <div class="etapa-navegacao">
                    <button class="etapa-voltar" type="button" data-etapa-anterior <?= $indice === 0 ? 'disabled' : '' ?>>
                        <?= icone('voltar') ?> Voltar
                    </button>
                    <?php if ($indice < $totalEtapas - 1): ?>
                        <button class="contato-carta etapa-avancar" type="button" data-etapa-proxima>
                            Continuar <?= icone('seta') ?>
                        </button>
                    <?php else: ?>
                        <button class="contato-carta etapa-avancar" type="submit">
                            Publicar carta <?= icone('check') ?>
                        </button>
                    <?php endif; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </form>
</article>
