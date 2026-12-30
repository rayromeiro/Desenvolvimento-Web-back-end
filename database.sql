CREATE DATABASE IF NOT EXISTS cambiofacil CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cambiofacil;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS operacoes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('conversao', 'limite', 'lucro') NOT NULL,
    moeda VARCHAR(30) NULL,
    valor_reais DECIMAL(15,2) NULL,
    taxa_cambio DECIMAL(15,6) NULL,
    valor_convertido DECIMAL(20,2) NULL,
    volume_atual DECIMAL(15,2) NULL,
    quantidade DECIMAL(15,2) NULL,
    limite_diario DECIMAL(15,2) NULL,
    aprovada TINYINT(1) NULL,
    valor_compra DECIMAL(15,2) NULL,
    valor_venda DECIMAL(15,2) NULL,
    lucro DECIMAL(30,2) NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Usuário padrão (senha: 123456)
INSERT IGNORE INTO usuarios (nome, email, senha_hash)
VALUES ('Administrador', 'admin@cambiofacil.local', '$2y$10$ONbwbUprcfJgGdl5P7rVNeGe.A.UScvUlRXUepUWLcxayExAVrBzm');
