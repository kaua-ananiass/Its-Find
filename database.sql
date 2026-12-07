-- Importe pelo phpMyAdmin em um banco novo.

CREATE DATABASE IF NOT EXISTS `achados_perdidos`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `achados_perdidos`;
SET NAMES utf8mb4;

-- INICIO CONTAS_GESTAO
-- Usuários da gestão
CREATE TABLE usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO usuarios (nome, email, senha)
VALUES (
    'Administrador',
    'admin@itsfind.test',
    '$2y$12$jR5nRQnxv1XB43SSWOElEuRmXuNn0nkzd1Oa/XGgEenFb.lzFA8fe'
);

-- Categorias de objetos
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

-- Locais do campus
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

-- Publicações do mural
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

    CONSTRAINT fk_publicacao_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias(id),

    CONSTRAINT fk_publicacao_local
        FOREIGN KEY (id_local) REFERENCES locais(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
