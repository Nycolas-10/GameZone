CREATE DATABASE IF NOT EXISTS gamezone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gamezone;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS pedido_itens;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  tipo ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(80) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE produtos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  categoria_id INT NOT NULL,
  nome VARCHAR(140) NOT NULL,
  descricao TEXT NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  estoque INT NOT NULL DEFAULT 0,
  imagem VARCHAR(255) DEFAULT NULL,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_produto_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id)
) ENGINE=InnoDB;

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  data_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  pagamento ENUM('PIX','Boleto','Cartão') NOT NULL,
  total DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_pedido_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE pedido_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  produto_id INT NOT NULL,
  quantidade INT NOT NULL,
  preco_unitario DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_item_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_item_produto FOREIGN KEY (produto_id) REFERENCES produtos(id)
) ENGINE=InnoDB;

INSERT INTO categorias (nome) VALUES
('Jogos'),('Consoles'),('Acessórios'),('Periféricos');

-- Conta administrativa de demonstração: admin@gamezone.com / password
-- Troque a senha depois do primeiro acesso.
INSERT INTO usuarios (nome,email,senha,tipo) VALUES
('Administrador GameZone','admin@gamezone.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');

INSERT INTO produtos (categoria_id,nome,descricao,preco,estoque,imagem) VALUES
(1,'Horizon Forbidden West','Aventura de mundo aberto em um futuro dominado por máquinas.','189.90',12,'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=800'),
(1,'EA Sports FC 25','Jogo de futebol com clubes, seleções e modos variados.','149.90',18,'https://images.unsplash.com/photo-1511512578047-dfb367046420?w=800'),
(2,'Console PlayStation 5','Console de nova geração para jogar seus títulos favoritos.','3499.90',4,'https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800'),
(3,'Controle sem fio','Controle confortável para sessões de jogo.','299.90',10,'https://images.unsplash.com/photo-1592840496694-26d035b52b48?w=800'),
(4,'Headset Gamer','Headset com microfone para comunicação durante as partidas.','219.90',15,'https://images.unsplash.com/photo-1599669454699-248893623440?w=800'),
(4,'Teclado Mecânico','Teclado mecânico para jogos e uso diário.','259.90',8,'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800');
