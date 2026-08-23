-- database/davagum.sql
-- Base de datos para DAVAGUM - Tienda de gomitas con alcohol

CREATE DATABASE IF NOT EXISTS davagum_db;
USE davagum_db;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion TEXT,
    ciudad VARCHAR(50),
    rol ENUM('cliente', 'admin') DEFAULT 'cliente',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de productos
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    alcohol_porcentaje INT NOT NULL,
    cantidad_gomitas INT DEFAULT 10,
    stock INT DEFAULT 0,
    imagen VARCHAR(255),
    categoria ENUM('soft', 'medium', 'strong') NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de pedidos
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    estado ENUM('pendiente', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    metodo_entrega ENUM('domicilio', 'tienda') DEFAULT 'domicilio',
    direccion_envio TEXT,
    ciudad_envio VARCHAR(50),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de detalles de pedido
CREATE TABLE detalles_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT,
    producto_id INT,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Insertar datos de ejemplo
INSERT INTO usuarios (nombre_completo, email, password, rol) VALUES
('Admin DAVAGUM', 'admin@davagum.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO productos (nombre, descripcion, precio, alcohol_porcentaje, stock, categoria) VALUES
('DAVAGUM SOFT', 'Gomitas suaves con 5% de alcohol', 20.00, 5, 50, 'soft'),
('DAVAGUM MEDIUM', 'Gomitas medianas con 10% de alcohol', 25.00, 10, 40, 'medium'),
('DAVAGUM STRONG', 'Gomitas fuertes con 15% de alcohol', 30.00, 15, 30, 'strong');

-- Insertar pedidos de ejemplo
INSERT INTO pedidos (usuario_id, total, estado, metodo_entrega) VALUES
(1, 115.00, 'pendiente', 'domicilio'),
(1, 90.00, 'enviado', 'domicilio'),
(1, 130.00, 'entregado', 'tienda'),
(1, 75.00, 'pendiente', 'domicilio'),
(1, 60.00, 'enviado', 'domicilio');

INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 2, 20.00, 40.00),
(1, 2, 3, 25.00, 75.00);