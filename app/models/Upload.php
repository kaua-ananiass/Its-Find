<?php

class Upload
{
    private const TAMANHO_MAXIMO = 5 * 1024 * 1024;
    private const RESOLUCAO_MAXIMA = 16000000;
    private const LADO_MAXIMO = 10000;

    public static function salvar(?array $arquivo, bool $obrigatorio): ?string
    {
        $erroUpload = $arquivo['error'] ?? UPLOAD_ERR_NO_FILE;
        $nenhumArquivo = !$arquivo || $erroUpload === UPLOAD_ERR_NO_FILE;

        if ($nenhumArquivo) {
            if ($obrigatorio) {
                throw new InvalidArgumentException('Adicione uma fotografia do objeto.');
            }

            return null;
        }

        if ($erroUpload !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Não foi possível receber a fotografia. Verifique o limite de 5 MB.');
        }

        if ($arquivo['size'] <= 0 || $arquivo['size'] > self::TAMANHO_MAXIMO) {
            throw new InvalidArgumentException('A fotografia deve ter até 5 MB.');
        }

        // Confere o conteúdo do arquivo, sem confiar no nome ou na extensão.
        $tiposPermitidos = ['image/jpeg', 'image/png', 'image/webp'];
        $informacoesArquivo = new finfo(FILEINFO_MIME_TYPE);
        $tipoArquivo = $informacoesArquivo->file($arquivo['tmp_name']);
        $dimensoes = @getimagesize($arquivo['tmp_name']);
        $mensagemImagemInvalida = 'Envie uma imagem JPG, PNG ou WEBP válida, de até 16 megapixels.';

        if (!in_array($tipoArquivo, $tiposPermitidos, true) || !$dimensoes) {
            throw new InvalidArgumentException($mensagemImagemInvalida);
        }

        $largura = $dimensoes[0];
        $altura = $dimensoes[1];
        $resolucao = $largura * $altura;

        if ($largura > self::LADO_MAXIMO || $altura > self::LADO_MAXIMO || $resolucao > self::RESOLUCAO_MAXIMA) {
            throw new InvalidArgumentException($mensagemImagemInvalida);
        }

        $conteudoArquivo = file_get_contents($arquivo['tmp_name']);
        $imagem = @imagecreatefromstring($conteudoArquivo);

        if (!$imagem) {
            throw new InvalidArgumentException('A imagem não pôde ser decodificada.');
        }

        // Regrava em JPEG para remover metadados e conteúdo extra do original.
        $nomeArquivo = bin2hex(random_bytes(16)) . '.jpg';
        $caminhoDestino = RAIZ . '/public/uploads/' . $nomeArquivo;
        $imagemSalva = imagejpeg($imagem, $caminhoDestino, 88);

        if (!$imagemSalva) {
            throw new RuntimeException('Não foi possível gravar a imagem.');
        }

        return $nomeArquivo;
    }

    public static function remover(?string $nomeArquivo): void
    {
        // Só permite remover nomes gerados por este sistema.
        if (!$nomeArquivo || !preg_match('/^[a-f0-9]{32}\.jpg$/', $nomeArquivo)) {
            return;
        }

        $caminhoArquivo = RAIZ . '/public/uploads/' . $nomeArquivo;

        if (is_file($caminhoArquivo)) {
            unlink($caminhoArquivo);
        }
    }
}
