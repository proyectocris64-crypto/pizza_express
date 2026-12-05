-- Base de datos del proyecto FENIX PIZZA
-- Importar desde phpMyAdmin (pestaña "Importar")
DROP DATABASE IF EXISTS pizza_express;
CREATE DATABASE pizza_express CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pizza_express;

-- Tabla de productos (todo el menú: pizzas, paquetes y entradas)
-- "categoria" dice en qué sección del menú aparece cada producto.
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  descripcion VARCHAR(200) NOT NULL,
  categoria VARCHAR(40) NOT NULL,
  precio DECIMAL(8,2) NOT NULL,
  imagen VARCHAR(60) NOT NULL DEFAULT 'pizza_queso.svg'
);

-- Tabla de pedidos (uno por cada compra)
CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre_cliente VARCHAR(80) NOT NULL,
  telefono VARCHAR(15) NOT NULL,
  direccion VARCHAR(150) NOT NULL,
  total DECIMAL(8,2) NOT NULL,
  estado VARCHAR(15) NOT NULL DEFAULT 'Pendiente',
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Detalle del pedido (qué pizzas lleva cada pedido)
CREATE TABLE detalle_pedido (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pedido_id INT NOT NULL,
  producto_id INT NOT NULL,
  cantidad INT NOT NULL,
  precio_unitario DECIMAL(8,2) NOT NULL,
  FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
  FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Usuarios del panel administrativo
CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(30) NOT NULL UNIQUE,
  clave VARCHAR(255) NOT NULL,
  nombre VARCHAR(80) NOT NULL DEFAULT '',
  telefono VARCHAR(15) NOT NULL DEFAULT '',
  rol VARCHAR(10) NOT NULL DEFAULT 'cliente'  -- 'admin' o 'cliente'
);

-- Datos de ejemplo: el menú de Fenix Pizza (18 especialidades, 6 paquetes y 2 entradas)
INSERT INTO productos (nombre, descripcion, categoria, precio, imagen) VALUES
('Fénix', 'Frijol, jalapeños, chorizo, tocino, pierna, champiñones, aguacate.', 'Las Favoritas de la Casa', 189.00, 'pizza_especial.svg'),
('Fénix Especial', 'Pepperoni, res, puerco, cebolla, pimiento verde, champiñones.', 'Las Favoritas de la Casa', 189.00, 'pizza_pepperoni.svg'),
('Especial', 'Jamón, pimiento verde, chorizo, champiñones, pepperoni.', 'Las Favoritas de la Casa', 189.00, 'pizza_pepperoni.svg'),
('Mexicana', 'Jamón, jitomate, cebolla, jalapeños, chorizo, aguacate.', 'Sabores Mexicanos', 189.00, 'pizza_especial.svg'),
('Poblana', 'Rajas poblanas, jalapeños, pollo, chorizo, aguacate.', 'Sabores Mexicanos', 189.00, 'pizza_especial.svg'),
('Ranchera', 'Pollo, rajas poblanas, elote, jitomate, cebolla.', 'Sabores Mexicanos', 189.00, 'pizza_especial.svg'),
('Pastor', 'Carne al pastor, piña, cebolla.', 'Sabores Mexicanos', 189.00, 'pizza_especial.svg'),
('Campestre', 'Pierna, pollo, jalapeños, aguacate.', 'Sabores Mexicanos', 189.00, 'pizza_especial.svg'),
('Carnes Frías', 'Tocino, pierna, pepperoni, salchicha.', 'Para Amantes de la Carne', 189.00, 'pizza_pepperoni.svg'),
('Bistec de Res', 'Carne de res, pimiento verde, cebolla, chile cuaresmeño.', 'Para Amantes de la Carne', 189.00, 'pizza_especial.svg'),
('Margarita', 'Jamón, chorizo, salchicha, tocino.', 'Para Amantes de la Carne', 189.00, 'pizza_queso.svg'),
('Clásica', 'Champiñones, jamón, pepperoni.', 'Para Amantes de la Carne', 189.00, 'pizza_pepperoni.svg'),
('Hawaiana', 'Jamón, piña, tocino.', 'Tropicales, Frescas y del Mar', 189.00, 'pizza_queso.svg'),
('Hawaiana Internacional', 'Jamón, piña, cereza, durazno.', 'Tropicales, Frescas y del Mar', 189.00, 'pizza_queso.svg'),
('Vegetariana', 'Champiñones, pimiento, cebolla, jitomate, jalapeños, elote.', 'Tropicales, Frescas y del Mar', 189.00, 'pizza_especial.svg'),
('Cubana', 'Pierna, jalapeños, atún, jitomate, aguacate.', 'Tropicales, Frescas y del Mar', 189.00, 'pizza_especial.svg'),
('Oriental', 'Champiñones frescos, granos de elote tierno y pollo sazonado.', 'Variedades Adicionales', 189.00, 'pizza_especial.svg'),
('Azteca y Hawaiana Especial', 'Disponibles también bajo pedido dentro de la carta de especialidades.', 'Variedades Adicionales', 189.00, 'pizza_queso.svg'),
('3 Pizzas Familiares', 'Cualquier especialidad a elegir.', 'Paquetes para Compartir', 499.00, 'paquete.svg'),
('3 Pizzas Grandes', 'Cualquier especialidad a elegir.', 'Paquetes para Compartir', 449.00, 'paquete.svg'),
('1 Pizza Rectangular', '24 porciones, orilla queso crema + Coca-Cola 2L.', 'Paquetes para Compartir', 399.00, 'paquete.svg'),
('3 Pizzas Medianas', 'Cualquier especialidad a elegir.', 'Paquetes para Compartir', 379.00, 'paquete.svg'),
('1 Rectangular Pepperoni', '24 porciones, orilla queso + Coca-Cola 2L.', 'Paquetes para Compartir', 359.00, 'paquete.svg'),
('1 Pizza Familiar Combo', 'Especialidad, orilla queso + Coca-Cola 2L.', 'Paquetes para Compartir', 299.00, 'paquete.svg'),
('Orden de Alitas', '6 piezas bañadas en salsa BBQ o Buffalo.', 'Entradas y Complementos', 99.00, 'alitas.svg'),
('Papas a la Francesa', 'Porción crujiente de 500 gramos.', 'Entradas y Complementos', 79.00, 'papas.svg');

-- Usuario: admin   Contraseña: admin123
INSERT INTO usuarios (usuario, clave, nombre, telefono, rol) VALUES
('admin', '$2y$10$VeICQVV8GjcmxlcctQEj3OlNU4HjGuj292kqjMoo8ysjv7LVlRQae', 'Administrador', '', 'admin'),
('cliente', '$2y$10$MykzYNbT4Tgs0JkT9TPxOeZRi11QC/cD0Li56SIQXtZAFxlrleIhe', 'Cliente de Prueba', '7710000000', 'cliente'),
('christian', '$2y$10$W7UBfsZ0FWyWZmoStpPj9OjtWJCBn6qUJfBtShqZp5SwV6ztU6iDq', 'Christian Arturo Barajas Flores', '7716706538', 'cliente'),
('dannya', '$2y$10$W7UBfsZ0FWyWZmoStpPj9OjtWJCBn6qUJfBtShqZp5SwV6ztU6iDq', 'Ortiz Vargas Dannya', '7752351101', 'cliente'),
('elias', '$2y$10$W7UBfsZ0FWyWZmoStpPj9OjtWJCBn6qUJfBtShqZp5SwV6ztU6iDq', 'Rodríguez Campero Elías Raziel', '7716245976', 'cliente');
