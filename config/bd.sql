-- Crear la tabla streamers

CREATE TABLE streamers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    nombre_real VARCHAR(100),
    followers INT DEFAULT 0,
    avatar VARCHAR(255),
    destacado TINYINT(1) DEFAULT 0
);

-- Crear la tabla usuarios


CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    ultima_visita DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_visitas INT DEFAULT 1
);



-- Insertar Streamers a la Base de Datos

INSERT INTO streamers (username, nombre_real, followers, avatar, destacado) VALUES
('Ibai', 'Ibai Llanos', 15000000, 'ibia.jpg', 1),
('AuronPlay', 'Raúl Álvarez', 14500000, 'auron.jpg', 0),
('TheGrefg', 'David Cánovas', 11000000, 'grefg.jpg', 0),
('Rubius', 'Rubén Doblas', 14000000, 'rubius.jpg', 0),
('Rivers_gg', 'Samanta Rivera', 6000000, 'rivers.jpg', 0),
('IlloJuan', 'Juan Alberto', 3800000, 'illojuan.jpg', 0),
('ElMariana', 'Osvaldo Palacios', 9000000, 'mariana.jpg', 0),
('Cristinini', 'Cristina López', 3300000, 'cristinini.jpg', 0),
('Knekro', 'Sergio García', 1000000, 'knekro.jpg', 0),
('Biyín', 'Sara Moledo', 3100000, 'biyin.jpg', 0);

-- 1. Crear tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Crear tabla intermedia (La relación M:N)
CREATE TABLE IF NOT EXISTS streamer_categorias (
    streamer_id INT NOT NULL,
    categoria_id INT NOT NULL,
    PRIMARY KEY (streamer_id, categoria_id),
    FOREIGN KEY (streamer_id) REFERENCES streamers(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Insertar algunas categorías de ejemplo
INSERT INTO categorias (nombre) VALUES ('Gaming'), ('Just Chatting'), ('ASMR'), ('Música'), ('Cocina');

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

CREATE TABLE streamer_categorias (
    streamer_id INT NOT NULL,
    categoria_id INT NOT NULL,
    PRIMARY KEY (streamer_id, categoria_id),
    FOREIGN KEY (streamer_id) REFERENCES streamers(id) ON DELETE CASCADE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE CASCADE
);

INSERT INTO categorias (nombre) VALUES ('Gaming'), ('Just Chatting'), ('Deportes'), ('Música');