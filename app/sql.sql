create database achadosweb;


use achadosweb;

CREATE TABLE usuarios (
    id int auto_incremente primary key,
    nome VARCHAR(100) not null,
    email VARCHAR(150) not null,
    senha_hash VARCHAR(255) not null,
    perfil enum('admin' , 'funcionario') not null,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE objetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    local_encontrado VARCHAR(150) NOT NULL,
    data_achado DATE NOT NULL,
    descricao TEXT,
    imagem VARCHAR(255),

    status ENUM(
        'Disponível',
        'Em análise',
        'Reservado',
        'Devolvido'
    ) DEFAULT 'Disponível',

    usuario_id INT,

    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
);

CREATE TABLE solicitacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,

    objeto_id INT NOT NULL,

    nome_solicitante VARCHAR(150) NOT NULL,

    contato VARCHAR(150) NOT NULL,

    vinculo VARCHAR(100) NOT NULL,

    justificativa TEXT NOT NULL,

    status ENUM(
        'Pendente',
        'Aprovada',
        'Atendida',
        'Recusada'
    ) DEFAULT 'Pendente',

    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
