DROP DATABASE IF EXISTS ativos_db;
CREATE DATABASE ativos_db CHARACTER SET utf8mb4;
USE ativos_db;

CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE fornecedor (
    id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    telefone VARCHAR(20)
);

CREATE TABLE ativo (
    id_ativo INT AUTO_INCREMENT PRIMARY KEY,
    id_fornecedor INT NOT NULL,
    patrimonio VARCHAR(20) NOT NULL UNIQUE,
    nome VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL,
    valor_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_fornecedor) REFERENCES fornecedor (id_fornecedor)
);


INSERT INTO usuario (nome, email, senha) VALUES
('Administrador', 'admin@pontocerto.com', '$2y$10$iiSFn5gzYLa9nPHn/Z0dVeIOzaqSaoCNaJvq4iOlbTPe1/pGvI9Q.'),
('Maria Souza', 'maria@pontocerto.com', '$2y$10$lVQi7hK0/mHOqx0FvbSAgO93GS8Bd80I6/EponlL6ZZn.e4LghwWW'),
('Joao Lima', 'joao@pontocerto.com', '$2y$10$QrXMNmllHqCIv3Cf5ObHsekqHGSPGer.b0qFQxm/4QR9BGPaBIkdW');

INSERT INTO fornecedor (nome, cnpj, telefone) VALUES
('TecnoInfo Distribuidora', '12.345.678/0001-90', '(11) 3456-7890'),
('Ferramentas Brasil Ltda', '23.456.789/0001-01', '(11) 2345-6789'),
('Segura EPI Comércio', '34.567.890/0001-12', '(11) 4567-8901');

INSERT INTO ativo (id_fornecedor, patrimonio, nome, quantidade, valor_unitario) VALUES
(1, 'PAT-0001', 'Notebook Dell Latitude', 5, 4500.00),
(1, 'PAT-0002', 'Leitor de código de barras', 10, 350.00),
(2, 'PAT-0003', 'Furadeira de impacto', 3, 420.50),
(3, 'PAT-0004', 'Capacete de segurança', 20, 45.90);
