-- Archivo: create_db.sql
-- Crea la base de datos y la tabla usada por el proyecto CRUD-usuarios-php-main

CREATE DATABASE IF NOT EXISTS `users_crud_php` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `users_crud_php`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `lastname` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Fila de ejemplo (password en texto plano solo para ejemplo; reemplazar por hash en producción)
INSERT INTO `users` (`name`, `lastname`, `username`, `password`, `email`) VALUES
('Juan', 'Pérez', 'juanp', 'password123', 'juan@example.com');
