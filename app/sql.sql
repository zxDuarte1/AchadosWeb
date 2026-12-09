create database achadosweb;


use achadosweb;

CREATE TABLE usuarios (
    id int auto_increment primary key,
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
    nome_solicitante VARCHAR(100) NOT NULL,
    contato VARCHAR(150) NOT NULL,
    vinculo VARCHAR(50) NOT NULL,
    justificativa VARCHAR(500) NOT NULL,

    status ENUM(
        'pendente',
        'aprovada',
        'rejeitada',
        'atendida'
    ) NOT NULL DEFAULT 'pendente',

    data_envio DATETIME DEFAULT CURRENT_TIMESTAMP,
    data_devolucao DATETIME NULL,
    analisado_por INT NULL,
    data_analise DATETIME NULL,

    FOREIGN KEY (objeto_id)
        REFERENCES objetos(id),

    FOREIGN KEY (analisado_por)
        REFERENCES usuarios(id)
        ON DELETE SET NULL
);


INSERT INTO usuarios (nome, email, senha_hash, perfil)
VALUES ('Fulano', 'fulano@email.com', '$2y$10$OAZzqz4z.VF..MVQxVGI5Oa66T5c9/K4AQGawYF0QIS3h.CjWHyhC', 'funcionario');


SHOW TABLES;

DESCRIBE usuarios;
DESCRIBE objetos;
DESCRIBE solicitacoes;
