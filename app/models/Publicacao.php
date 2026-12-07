<?php

// Regras da publicação. A consulta ao banco fica nos DAOs.
class Publicacao
{
    public const TIPOS = [
        'perdido' => 'Perdido',
        'encontrado' => 'Encontrado',
    ];

    public const STATUS = [
        'ativo' => 'Em aberto',
        'recuperado' => 'Recuperado',
        'inativo' => 'Inativo',
    ];

    public static function validar(array $dados): array
    {
        $erros = [];
        $tamanhoNome = mb_strlen($dados['nome_responsavel']);
        $tamanhoTitulo = mb_strlen($dados['titulo']);
        $tamanhoDescricao = mb_strlen($dados['descricao']);

        if ($tamanhoNome < 3 || $tamanhoNome > 100) {
            $erros[] = 'Informe seu nome entre 3 e 100 caracteres.';
        }

        if (!isset(self::TIPOS[$dados['tipo']])) {
            $erros[] = 'Selecione o tipo da publicação.';
        }

        if ($tamanhoTitulo < 3 || $tamanhoTitulo > 100) {
            $erros[] = 'O nome do objeto deve ter entre 3 e 100 caracteres.';
        }

        if ($tamanhoDescricao < 10 || $tamanhoDescricao > 3000) {
            $erros[] = 'A descrição deve ter entre 10 e 3.000 caracteres.';
        }

        // Comparar o texto evita aceitar datas corrigidas pelo PHP, como 31/02.
        $dataOcorrencia = DateTimeImmutable::createFromFormat('!Y-m-d', $dados['data_ocorrencia']);
        $dataValida = $dataOcorrencia && $dataOcorrencia->format('Y-m-d') === $dados['data_ocorrencia'];
        $hoje = new DateTimeImmutable('today');

        if (!$dataValida || $dataOcorrencia > $hoje) {
            $erros[] = 'Informe uma data válida que não esteja no futuro.';
        }

        if (!in_array($dados['tipo_contato'], ['email', 'whatsapp'], true)) {
            $erros[] = 'Selecione o tipo de contato.';
        } elseif ($dados['tipo_contato'] === 'email') {
            $emailValido = filter_var($dados['contato'], FILTER_VALIDATE_EMAIL);

            if (!$emailValido || strlen($dados['contato']) > 190) {
                $erros[] = 'Informe um e-mail de contato válido.';
            }
        } else {
            // O Controller já retirou espaços, parênteses e o sinal de +.
            $telefoneValido = preg_match('/^[1-9][0-9]{9,14}$/', $dados['contato']);

            if (!$telefoneValido) {
                $erros[] = 'Informe o WhatsApp com código do país e DDD, usando de 10 a 15 dígitos.';
            }
        }

        return $erros;
    }
}
