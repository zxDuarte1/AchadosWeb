CREATE DATABASE achadosweb;


USE achadosweb;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('visitante', 'gerente', 'administrador') NOT NULL DEFAULT 'visitante'
);