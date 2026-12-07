'use strict';

// Os botões funcionam com Enter e Espaço. Clicar na carta também a vira.
document.querySelectorAll('[data-carta]').forEach(carta => {
    const frente = carta.querySelector('[data-frente]');
    const verso = carta.querySelector('[data-verso]');
    const abrir = carta.querySelector('[data-virar]');
    const voltar = carta.querySelector('[data-voltar]');

    function virar(aberta, moverFoco = false) {
        carta.classList.toggle('virada', aberta);
        abrir.setAttribute('aria-expanded', String(aberta));
        const visivel = aberta ? verso : frente;
        const oculta = aberta ? frente : verso;
        visivel.inert = false;
        visivel.setAttribute('aria-hidden', 'false');
        if (moverFoco) (aberta ? voltar : abrir).focus({ preventScroll: true });
        oculta.inert = true;
        oculta.setAttribute('aria-hidden', 'true');
    }

    virar(false);

    carta.addEventListener('click', evento => {
        if (evento.target.closest('a')) return;
        // Permite selecionar e copiar as informações sem virar a carta.
        if (window.getSelection().toString().trim()) return;
        const aberta = carta.classList.contains('virada');
        const moverFoco = Boolean(evento.target.closest('button')) || carta.contains(document.activeElement);
        virar(!aberta, moverFoco);
    });

    carta.addEventListener('keydown', evento => {
        if (evento.key === 'Escape' && carta.classList.contains('virada')) {
            virar(false, true);
        }
    });
});


// O editor é um baralho de etapas. Os dados ficam no mesmo formulário.
const criacao = document.querySelector('[data-criacao]');
if (criacao) {
    const convite = criacao.querySelector('[data-iniciar-carta]');
    const form = criacao.querySelector('[data-editor]');
    const etapas = [...form.querySelectorAll('[data-etapa]')];
    const progresso = form.querySelector('[data-progresso-criacao]');
    const upload = form.querySelector('[data-upload]');
    const previews = [...form.querySelectorAll('[data-preview]')];
    const escolhaFoto = form.querySelector('.foto-escolha');
    const aviso = form.querySelector('[data-upload-erro]');
    const movimentoReduzido = window.matchMedia('(prefers-reduced-motion: reduce)');
    let atual = 0;
    let animando = false;
    let temporizador;
    let imagemUrl;

    function atualizarRevisao() {
        form.querySelectorAll('[data-revisao]').forEach(destino => {
            const campo = form.elements.namedItem(destino.dataset.revisao);
            let valor = campo.value.trim();
            if (campo.tagName === 'SELECT') valor = campo.selectedOptions[0]?.textContent || '';
            if (campo.name === 'tipo') valor = campo.value === 'encontrado' ? 'Encontrado' : 'Perdido';
            if (campo.name === 'data_ocorrencia' && valor) valor = valor.split('-').reverse().join('/');
            destino.textContent = valor;
        });
    }

    function mostrarEtapa(indice, focar = true) {
        atual = Math.max(0, Math.min(indice, etapas.length - 1));
        const visivel = etapas[atual];
        etapas.forEach((etapa, i) => {
            etapa.classList.remove('etapa-ativa', 'etapa-proxima', 'etapa-depois', 'etapa-saindo', 'etapa-saindo-volta');
            const profundidade = i - atual;
            if (profundidade === 0) etapa.classList.add('etapa-ativa');
            else if (profundidade === 1) etapa.classList.add('etapa-proxima');
            else if (profundidade === 2) etapa.classList.add('etapa-depois');
        });
        visivel.inert = false;
        visivel.setAttribute('aria-hidden', 'false');
        if (focar) (visivel.querySelector('input, select, textarea') || visivel.querySelector('[type=submit]')).focus({ preventScroll: true });
        etapas.forEach(etapa => {
            if (etapa !== visivel) {
                etapa.inert = true;
                etapa.setAttribute('aria-hidden', 'true');
            }
        });
        atualizarRevisao();
        const titulo = visivel.querySelector('h2').textContent;
        progresso.textContent = `Etapa ${atual + 1} de ${etapas.length}: ${titulo}`;
    }

    function validarEtapa(indice) {
        for (const campo of etapas[indice].querySelectorAll('input, select, textarea')) {
            if (!campo.checkValidity()) {
                mostrarEtapa(indice, false);
                campo.reportValidity();
                return false;
            }
        }
        return true;
    }

    function irPara(indice) {
        if (animando || indice < 0 || indice >= etapas.length) return;
        if (indice > atual && !validarEtapa(atual)) return;
        if (movimentoReduzido.matches) { mostrarEtapa(indice); return; }
        animando = true;
        etapas[atual].classList.add(indice > atual ? 'etapa-saindo' : 'etapa-saindo-volta');
        temporizador = window.setTimeout(() => {
            animando = false;
            mostrarEtapa(indice);
        }, 240);
    }

    function iniciar(focar = true) {
        convite.hidden = true;
        form.hidden = false;
        criacao.classList.add('editando');
        convite.setAttribute('aria-expanded', 'true');
        mostrarEtapa(0, focar);
    }

    convite.addEventListener('click', evento => { evento.preventDefault(); iniciar(); });
    etapas.forEach((etapa, i) => {
        etapa.querySelector('[data-etapa-anterior]').addEventListener('click', () => irPara(i - 1));
        etapa.querySelector('[data-etapa-proxima]')?.addEventListener('click', () => irPara(i + 1));
    });

    form.noValidate = true;
    form.addEventListener('submit', evento => {
        // Enter avança a etapa atual; somente a revisão publica de fato.
        if (atual < etapas.length - 1) {
            evento.preventDefault();
            irPara(atual + 1);
            return;
        }
        for (let i = 0; i < etapas.length; i++) {
            if (!validarEtapa(i)) { evento.preventDefault(); return; }
        }
    });
    form.addEventListener('keydown', evento => {
        const campoEditavel = evento.target.matches('input, select, textarea');
        if (evento.key === 'Escape' && atual > 0) {
            evento.preventDefault();
            irPara(atual - 1);
        } else if (!campoEditavel && ['ArrowRight', 'ArrowLeft'].includes(evento.key)) {
            evento.preventDefault();
            irPara(atual + (evento.key === 'ArrowRight' ? 1 : -1));
        }
    });

    // Deslize pelo cabeçalho, sem interferir na digitação ou no envio da foto.
    form.querySelectorAll('[data-arrastar-etapa]').forEach(cabecalho => {
        let arrasto;
        cabecalho.addEventListener('pointerdown', evento => {
            if (evento.target.closest('button') || evento.button !== 0 || animando) return;
            arrasto = { x: evento.clientX, y: evento.clientY, id: evento.pointerId };
            cabecalho.setPointerCapture(evento.pointerId);
        });
        cabecalho.addEventListener('pointerup', evento => {
            if (!arrasto || arrasto.id !== evento.pointerId) return;
            const dx = evento.clientX - arrasto.x;
            const dy = evento.clientY - arrasto.y;
            arrasto = null;
            if (Math.abs(dx) > 55 && Math.abs(dx) > Math.abs(dy)) irPara(atual + (dx < 0 ? 1 : -1));
        });
        cabecalho.addEventListener('pointercancel', () => { arrasto = null; });
    });

    form.querySelectorAll('[data-cancelar-carta]').forEach(botao => botao.addEventListener('click', () => {
        window.clearTimeout(temporizador);
        animando = false;
        form.reset();
        if (imagemUrl) URL.revokeObjectURL(imagemUrl);
        imagemUrl = null;
        upload.setCustomValidity('');
        previews.forEach(preview => { preview.hidden = true; preview.removeAttribute('src'); });
        escolhaFoto.classList.remove('com-foto');
        aviso.textContent = '';
        mostrarEtapa(0, false);
        form.hidden = true;
        convite.hidden = false;
        criacao.classList.remove('editando');
        convite.setAttribute('aria-expanded', 'false');
        convite.focus({ preventScroll: true });
    }));

    upload.addEventListener('change', () => {
        const arquivo = upload.files[0];
        upload.setCustomValidity('');
        if (imagemUrl) URL.revokeObjectURL(imagemUrl);
        previews.forEach(preview => { preview.hidden = true; preview.removeAttribute('src'); });
        escolhaFoto.classList.remove('com-foto');
        aviso.textContent = '';
        if (!arquivo) return;
        if (arquivo.size > 5 * 1024 * 1024 || !['image/jpeg', 'image/png', 'image/webp'].includes(arquivo.type)) {
            aviso.textContent = 'Escolha uma foto JPG, PNG ou WEBP de até 5 MB.';
            upload.setCustomValidity(aviso.textContent);
            upload.reportValidity();
            return;
        }
        imagemUrl = URL.createObjectURL(arquivo);
        previews.forEach(preview => { preview.src = imagemUrl; preview.hidden = false; });
        escolhaFoto.classList.add('com-foto');
    });
    if (form.hasAttribute('data-abrir-inicial')) iniciar(false);
}


// A exclusão continua sendo feita pelo PHP; aqui pedimos apenas a confirmação.
document.querySelectorAll('[data-confirmar-exclusao]').forEach(formulario => {
    formulario.addEventListener('submit', evento => {
        if (!window.confirm('Excluir este objeto e sua foto definitivamente?')) {
            evento.preventDefault();
        }
    });
});
