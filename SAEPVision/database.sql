SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS saepvision CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE saepvision;

DROP TABLE IF EXISTS tb_curtida;
DROP TABLE IF EXISTS tb_publicacao;
DROP TABLE IF EXISTS tb_usuario;

CREATE TABLE tb_usuario (
  id_usuario      INT AUTO_INCREMENT PRIMARY KEY,
  nome            VARCHAR(100) NOT NULL,
  nome_usuario    VARCHAR(100) NOT NULL UNIQUE,
  email           VARCHAR(150) NOT NULL UNIQUE,
  senha           VARCHAR(255) NOT NULL,
  imagem_usuario  VARCHAR(255) NULL,
  tipo            ENUM('usuario','fotografo') NOT NULL DEFAULT 'usuario',
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE tb_publicacao (
  id_publicacao   INT AUTO_INCREMENT PRIMARY KEY,
  titulo_imagem   VARCHAR(120) NOT NULL,
  local_foto      VARCHAR(120) NOT NULL,
  id_usuario      INT NOT NULL,
  url_fotografia  VARCHAR(255) NOT NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_publicacao_usuario FOREIGN KEY (id_usuario) REFERENCES tb_usuario(id_usuario) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tb_curtida (
  id_curtida      INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario      INT NOT NULL,
  id_publicacao   INT NOT NULL,
  created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_curtida (id_usuario, id_publicacao),
  CONSTRAINT fk_curtida_usuario FOREIGN KEY (id_usuario) REFERENCES tb_usuario(id_usuario) ON DELETE CASCADE,
  CONSTRAINT fk_curtida_publicacao FOREIGN KEY (id_publicacao) REFERENCES tb_publicacao(id_publicacao) ON DELETE CASCADE
) ENGINE=InnoDB;


INSERT INTO tb_usuario (id_usuario, nome, nome_usuario, email, senha, imagem_usuario, tipo, created_at, updated_at) VALUES
(1,'fotografo1','fotografo_1','fotografo1@email.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','fotografo1.jpg','fotografo','2025-03-25 12:40:08','2025-03-25 12:40:08'),
(2,'fotografo2','fotografo_2','fotografo2@gmail.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','fotografo2.jpg','fotografo','2025-03-25 12:42:56','2025-03-25 12:42:56'),
(3,'fotografo3','fotografo_3','fotografo3@gmail.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','fotografo3.jpg','fotografo','2025-03-25 12:45:44','2025-03-25 12:45:44'),
(4,'usuario1','usuario_1','usuario1@gmail.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','usuario1.jpg','usuario','2025-03-25 12:48:32','2025-03-25 12:48:32'),
(5,'usuario2','usuario_2','usuario2@gmail.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','usuario2.jpg','usuario','2025-03-25 12:51:20','2025-03-25 12:51:20'),
(6,'usuario3','usuario_3','usuario3@gmail.com','$2y$10$HOc8HkQDB0e7ryjuduccaOz7/YiC7ojpigz/hMcDvMnBugksPWgGK','usuario3.jpg','usuario','2025-03-25 12:54:08','2025-03-25 12:54:08');

INSERT INTO tb_publicacao (titulo_imagem, local_foto, id_usuario, url_fotografia) VALUES
('Cidade ao anoitecer','São Paulo',1,'foto1.jpg'),
('Cachoeira ao pôr do sol','Islândia',1,'foto2.jpg'),
('Montanhas na neblina','Nepal',1,'foto3.jpg'),
('Casa na montanha','Islândia',2,'foto4.jpg'),
('Pico nevado','Serra Nevada',2,'foto5.jpg'),
('Rio na floresta','Canadá',2,'foto6.jpg'),
('Lua sobre as montanhas','Serra da Mantiqueira',3,'foto7.jpg'),
('Skyline em dia de sol','Belo Horizonte',3,'foto8.jpg'),
('Luz na floresta','Campos do Jordão',3,'foto9.jpg');

INSERT INTO tb_curtida (id_usuario, id_publicacao) VALUES
(4,1),(5,1),(6,1),(2,1),(4,2),(5,2),(4,4),(6,4),(1,4),(5,7),(6,7),(4,9);
