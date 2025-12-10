-- Archivo: cine_add.sql (con FOREIGN KEYS)
-- Importable en la base de datos `inventario_ani`

CREATE DATABASE IF NOT EXISTS `inventario_ani` DEFAULT CHARACTER SET utf8 COLLATE utf8_spanish2_ci;
USE `inventario_ani`;

-- Aseguramos existencia de tablas referenciadas (si ya existen, no se re-crean)
CREATE TABLE IF NOT EXISTS `usuario` (
  `usuario_id` int(10) NOT NULL AUTO_INCREMENT,
  `usuario_nombre` varchar(40) NOT NULL,
  `usuario_apellido` varchar(40) NOT NULL,
  `usuario_usuario` varchar(20) NOT NULL,
  `usuario_clave` varchar(200) NOT NULL,
  `usuario_email` varchar(70) DEFAULT NULL,
  PRIMARY KEY (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

CREATE TABLE IF NOT EXISTS `categoria` (
  `categoria_id` int(7) NOT NULL AUTO_INCREMENT,
  `categoria_nombre` varchar(50) NOT NULL,
  `categoria_ubicacion` varchar(150) NOT NULL,
  PRIMARY KEY (`categoria_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Clientes
CREATE TABLE IF NOT EXISTS `cliente` (
  `cliente_id` INT(10) NOT NULL AUTO_INCREMENT,
  `cliente_nombre` VARCHAR(150) NOT NULL,
  `cliente_email` VARCHAR(150) DEFAULT NULL,
  `cliente_telefono` VARCHAR(50) DEFAULT NULL,
  `cliente_documento` VARCHAR(50) DEFAULT NULL,
  PRIMARY KEY (`cliente_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Películas (enlazadas a categoría y usuario)
CREATE TABLE IF NOT EXISTS `pelicula` (
  `pelicula_id` INT(10) NOT NULL AUTO_INCREMENT,
  `pelicula_codigo` VARCHAR(70) NOT NULL,
  `pelicula_titulo` VARCHAR(255) NOT NULL,
  `pelicula_genero` VARCHAR(100) DEFAULT NULL,
  `pelicula_precio_ticket` DECIMAL(10,2) NOT NULL,
  `pelicula_duracion` INT DEFAULT NULL,
  `pelicula_foto` VARCHAR(500) DEFAULT NULL,
  `pelicula_stock_entradas` INT DEFAULT 0,
  `categoria_id` INT(7) DEFAULT NULL,
  `usuario_id` INT(10) DEFAULT NULL,
  PRIMARY KEY (`pelicula_id`),
  KEY `idx_pelicula_categoria` (`categoria_id`),
  KEY `idx_pelicula_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Productos de comida
CREATE TABLE IF NOT EXISTS `producto_comida` (
  `comida_id` INT(10) NOT NULL AUTO_INCREMENT,
  `comida_codigo` VARCHAR(70) NOT NULL,
  `comida_nombre` VARCHAR(150) NOT NULL,
  `comida_precio` DECIMAL(10,2) NOT NULL,
  `comida_stock` INT DEFAULT 0,
  `comida_foto` VARCHAR(500) DEFAULT NULL,
  `usuario_id` INT(10) DEFAULT NULL,
  PRIMARY KEY (`comida_id`),
  KEY `idx_producto_comida_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Ventas de entradas
CREATE TABLE IF NOT EXISTS `venta_entrada` (
  `venta_id` INT(10) NOT NULL AUTO_INCREMENT,
  `cliente_id` INT(10) NOT NULL,
  `pelicula_id` INT(10) NOT NULL,
  `cantidad` INT NOT NULL,
  `total` DECIMAL(12,2) NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` INT(10) DEFAULT NULL,
  PRIMARY KEY (`venta_id`),
  KEY `idx_venta_entrada_cliente` (`cliente_id`),
  KEY `idx_venta_entrada_pelicula` (`pelicula_id`),
  KEY `idx_venta_entrada_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Ventas de comida
CREATE TABLE IF NOT EXISTS `venta_comida` (
  `venta_id` INT(10) NOT NULL AUTO_INCREMENT,
  `cliente_id` INT(10) NOT NULL,
  `comida_id` INT(10) NOT NULL,
  `cantidad` INT NOT NULL,
  `total` DECIMAL(12,2) NOT NULL,
  `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_id` INT(10) DEFAULT NULL,
  PRIMARY KEY (`venta_id`),
  KEY `idx_venta_comida_cliente` (`cliente_id`),
  KEY `idx_venta_comida_comida` (`comida_id`),
  KEY `idx_venta_comida_usuario` (`usuario_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- Ahora agregamos las restricciones FOREIGN KEY (asegúrate que inventario_ani ya tenga las tablas base)
ALTER TABLE `pelicula`
  ADD CONSTRAINT `fk_pelicula_categoria` FOREIGN KEY (`categoria_id`) REFERENCES `categoria` (`categoria_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pelicula_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `producto_comida`
  ADD CONSTRAINT `fk_producto_comida_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `venta_entrada`
  ADD CONSTRAINT `fk_venta_entrada_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`cliente_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_venta_entrada_pelicula` FOREIGN KEY (`pelicula_id`) REFERENCES `pelicula` (`pelicula_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_venta_entrada_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `venta_comida`
  ADD CONSTRAINT `fk_venta_comida_cliente` FOREIGN KEY (`cliente_id`) REFERENCES `cliente` (`cliente_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_venta_comida_comida` FOREIGN KEY (`comida_id`) REFERENCES `producto_comida` (`comida_id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_venta_comida_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuario` (`usuario_id`) ON DELETE SET NULL ON UPDATE CASCADE;
