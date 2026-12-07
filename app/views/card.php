<?php

$recuperado = $publicacao['status'] === 'recuperado';
$tema = $recuperado ? 'recuperado' : $publicacao['tipo'];
$rotulo = $recuperado ? 'Recuperado' : Publicacao::TIPOS[$publicacao['tipo']];
$encontrado = $publicacao['tipo'] === 'encontrado';
$textoLocal = $encontrado ? 'Onde foi encontrado' : 'Onde foi perdido';
$textoResponsavel = $encontrado ? 'Quem encontrou' : 'Publicado por';
$resumo = $encontrado ? 'Um objeto à espera do seu dono.' : 'Uma ajudinha para encontrar de novo.';
$numero = str_pad((string) $publicacao['id'], 3, '0', STR_PAD_LEFT);

if ($publicacao['tipo_contato'] === 'whatsapp') {
    $telefone = preg_replace('/[^0-9]/', '', $publicacao['contato']);
    $contatoUrl = 'https://wa.me/' . $telefone;
} else {
    $contatoUrl = 'mailto:' . $publicacao['contato'];
}

$versoId = 'verso-' . $publicacao['id'];
?>
<article class="carta carta-<?= escapar($tema) ?>" data-carta>
    <div class="carta-giro">
        <div class="carta-face carta-frente" data-frente>
            <div class="carta-cabecalho">
                <span class="carta-tipo"><span class="ponto"></span><?= escapar($rotulo) ?></span>
                <span class="carta-numero">#<?= escapar($numero) ?></span>
            </div>
            <h2><?= escapar($publicacao['titulo']) ?></h2>
            <div class="carta-imagem"><?= foto($publicacao) ?></div>
            <div class="carta-categoria">
                <span><?= escapar($publicacao['categoria']) ?></span>
                <span aria-hidden="true">✦</span>
            </div>
            <p class="carta-resumo"><?= escapar($resumo) ?></p>
            <button
                class="virar-carta"
                type="button"
                data-virar
                aria-expanded="false"
                aria-controls="<?= escapar($versoId) ?>"
                aria-label="Ver informações de <?= escapar($publicacao['titulo']) ?>"
            >
                Clique para descobrir <span aria-hidden="true">↻</span>
            </button>
        </div>

        <div class="carta-face carta-verso" id="<?= escapar($versoId) ?>" data-verso>
            <div class="carta-cabecalho">
                <span class="carta-tipo">Sobre o objeto</span>
                <span class="carta-numero">#<?= escapar($numero) ?></span>
            </div>
            <h2><?= escapar($publicacao['titulo']) ?></h2>
            <div class="carta-detalhes" tabindex="0" aria-label="Informações de <?= escapar($publicacao['titulo']) ?>">
                <p class="descricao"><?= nl2br(escapar($publicacao['descricao'])) ?></p>
                <dl>
                    <div>
                        <dt><?= icone('pin') ?> <?= escapar($textoLocal) ?></dt>
                        <dd><?= escapar($publicacao['local']) ?></dd>
                    </div>
                    <div>
                        <dt><?= icone('usuario') ?> <?= escapar($textoResponsavel) ?></dt>
                        <dd><?= escapar($publicacao['responsavel']) ?></dd>
                    </div>
                    <div class="dupla">
                        <div>
                            <dt><?= icone('calendario') ?> Data</dt>
                            <dd><?= escapar(formatarData($publicacao['data_ocorrencia'])) ?></dd>
                        </div>
                        <div>
                            <dt><?= icone('check') ?> Situação</dt>
                            <dd><?= escapar(Publicacao::STATUS[$publicacao['status']]) ?></dd>
                        </div>
                    </div>
                </dl>
            </div>
            <a
                class="contato-carta"
                href="<?= escapar($contatoUrl) ?>"
                <?= $publicacao['tipo_contato'] === 'whatsapp' ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
            >
                <?= icone('mail') ?> Entrar em contato <?= icone('seta') ?>
            </a>
            <button class="virar-carta" type="button" data-voltar aria-label="Voltar à foto de <?= escapar($publicacao['titulo']) ?>">
                <span aria-hidden="true">↶</span> Voltar à carta
            </button>
        </div>
    </div>
</article>
