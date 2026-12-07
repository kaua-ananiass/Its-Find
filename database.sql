-- itsfind: MySQL do MAMP, banco simples com 4 tabelas.
-- Pode ser importado pela aba Importar do phpMyAdmin.
-- Importe este arquivo em um banco NOVO. Ele não apaga tabelas existentes.
-- Ordem: primeiro os cadastros (categorias e locais), depois as publicações.
CREATE DATABASE IF NOT EXISTS `achados_perdidos`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `achados_perdidos`;
SET NAMES utf8mb4;

-- INICIO CONTAS_GESTAO
-- 1. USUARIOS: contas que podem entrar na gestão e excluir publicações.
-- Conta fictícia: admin@itsfind.test / Itsfind@2026.
-- Hash gerado com password_hash('Itsfind@2026', PASSWORD_DEFAULT).
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (nome, email, senha) VALUES
    ('Administrador', 'admin@itsfind.test', '$2y$12$jR5nRQnxv1XB43SSWOElEuRmXuNn0nkzd1Oa/XGgEenFb.lzFA8fe');
-- FIM CONTAS_GESTAO

-- 2. CATEGORIAS: cada linha representa um grupo de objetos.
-- PRIMARY KEY identifica uma linha. AUTO_INCREMENT gera o próximo número.
CREATE TABLE categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL UNIQUE,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO categorias (id, nome) VALUES
    (1, 'Eletrônicos'),
    (2, 'Documentos'),
    (3, 'Material escolar'),
    (4, 'Roupas e acessórios'),
    (5, 'Chaves'),
    (6, 'Garrafas e copos'),
    (7, 'Mochilas e bolsas'),
    (8, 'Outros');

-- 3. LOCAIS: cada linha representa um lugar do campus.
CREATE TABLE locais (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL UNIQUE,
    status ENUM('ativo', 'inativo') NOT NULL DEFAULT 'ativo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO locais (id, nome) VALUES
    (1, 'Biblioteca'),
    (2, 'Laboratórios'),
    (3, 'Salas de aula'),
    (4, 'Estacionamento'),
    (5, 'Cantina'),
    (6, 'Auditório'),
    (7, 'Quadra esportiva'),
    (8, 'Corredores'),
    (9, 'Área de convivência'),
    (10, 'Outros locais');

-- 4. PUBLICACOES: cada linha vira uma carta no mural.
-- FOREIGN KEY liga a publicação a uma categoria e a um local existentes.
-- Publicar é público; nome_responsavel identifica quem enviou o objeto.
-- A tabela usuarios é usada somente para acessar a gestão.
CREATE TABLE publicacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome_responsavel VARCHAR(100) NOT NULL,
    id_categoria INT UNSIGNED NOT NULL,
    id_local INT UNSIGNED NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    descricao TEXT NOT NULL,
    tipo ENUM('perdido', 'encontrado') NOT NULL,
    foto VARCHAR(190) NOT NULL,
    tipo_contato ENUM('email', 'whatsapp') NOT NULL,
    contato VARCHAR(190) NOT NULL,
    data_ocorrencia DATE NOT NULL,
    status ENUM('ativo', 'recuperado', 'inativo') NOT NULL DEFAULT 'ativo',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_publicacao_categoria FOREIGN KEY (id_categoria) REFERENCES categorias(id),
    CONSTRAINT fk_publicacao_local FOREIGN KEY (id_local) REFERENCES locais(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- As publicações serão cadastradas pelo formulário do site.
