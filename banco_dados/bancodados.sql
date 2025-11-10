CREATE DATABASE farmaciavila_db;
USE farmaciavila_db;

CREATE TABLE medicamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    tipo ENUM('Comprimido', 'Xarope', 'Pomada', 'Injeção') NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    validade DATE NOT NULL,
    quantidade INT NOT NULL
);

CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);


INSERT INTO medicamentos (nome, tipo, preco, validade, quantidade) 
VALUES
('Paracetamol', 'Comprimido', 7.0, '2025-08-15', 25),

INSERT INTO usuarios (nome, email, senha) VALUES
('Rudolfo', 'rudolfo@hmail.com', 'admin123');