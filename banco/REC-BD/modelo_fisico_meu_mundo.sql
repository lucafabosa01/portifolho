-- =====================================================
-- Modelo físico - Meu Mundo
-- =====================================================
CREATE DATABASE IF NOT EXISTS meu_mundo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE meu_mundo;

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE
);

CREATE TABLE assuntos (
    id_assunto INT AUTO_INCREMENT PRIMARY KEY,
    descricao  VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nome         VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE mensagens (
    id_mensagem INT AUTO_INCREMENT PRIMARY KEY,
    texto       TEXT NOT NULL,
    data_envio  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_usuario  INT NOT NULL,
    id_assunto  INT NOT NULL,
    CONSTRAINT fk_mensagens_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    CONSTRAINT fk_mensagens_assuntos
        FOREIGN KEY (id_assunto) REFERENCES assuntos(id_assunto)
);

CREATE TABLE conteudos (
    id_conteudo  INT AUTO_INCREMENT PRIMARY KEY,
    titulo       VARCHAR(150) NOT NULL,
    descricao    TEXT,
    imagem       VARCHAR(255),
    id_categoria INT NOT NULL,
    CONSTRAINT fk_conteudos_categorias
        FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
);

CREATE TABLE comentarios (
    id_comentario   INT AUTO_INCREMENT PRIMARY KEY,
    texto           TEXT NOT NULL,
    data_comentario TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    id_usuario      INT NOT NULL,
    id_conteudo     INT NOT NULL,
    CONSTRAINT fk_comentarios_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    CONSTRAINT fk_comentarios_conteudos
        FOREIGN KEY (id_conteudo) REFERENCES conteudos(id_conteudo)
        ON DELETE CASCADE
);

-- Relacionamento N:N entre usuarios e conteudos
CREATE TABLE curtidas (
    id_usuario   INT NOT NULL,
    id_conteudo  INT NOT NULL,
    data_curtida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_usuario, id_conteudo),
    CONSTRAINT fk_curtidas_usuarios
        FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    CONSTRAINT fk_curtidas_conteudos
        FOREIGN KEY (id_conteudo) REFERENCES conteudos(id_conteudo)
        ON DELETE CASCADE
);

-- Dados iniciais
INSERT INTO categorias (nome) VALUES ('Sobre mim'), ('Esportes'), ('Carros');
INSERT INTO assuntos (descricao) VALUES ('Dúvida'), ('Elogio'), ('Sugestão'), ('Outro');
INSERT INTO conteudos (titulo, descricao, imagem, id_categoria) VALUES
    ('Futevôlei', 'Meus interesses esportivos.', 'img/futevolei.png', 2),
    ('Omega', 'A parte do site sobre carros.', 'img/omega.png', 3);
