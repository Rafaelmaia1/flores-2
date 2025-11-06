DROP DATABASE IF EXISTS steamkeys_db;
CREATE DATABASE steamkeys_db;
USE steamkeys_db;

CREATE TABLE jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    chave_jogo VARCHAR(50) NOT NULL,
    categoria_id INT,
    imagem VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO jogos (nome, descricao, preco, chave_jogo, categoria_id, imagem) VALUES
('GTA V', 'Jogo de mundo aberto com ação e corrida.', 59.90, 'STEAM-ABCD-1234', 1, 'https://cdn.cloudflare.steamstatic.com/steam/apps/271590/header.jpg'),
('The Witcher 3', 'RPG de fantasia com mundo aberto.', 89.90, 'STEAM-WTCH-5678', 2, 'https://cdn.cloudflare.steamstatic.com/steam/apps/292030/header.jpg'),
('Farming Simulator', 'Jogo de simulação de fazenda.', 49.90, 'STEAM-FARM-9123', 3, 'https://cdn.cloudflare.steamstatic.com/steam/apps/409720/header.jpg');
