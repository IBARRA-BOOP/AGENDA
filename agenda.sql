-- =====================================================
-- Base de datos: Agenda Telefonica (3FN)
-- =====================================================

CREATE DATABASE IF NOT EXISTS agenda
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE agenda;

-- Tabla principal de contactos.
-- 1FN: Cada campo almacena un solo valor atomico (sin listas ni grupos repetidos).
-- 2FN: La clave primaria es simple (id), y todos los atributos dependen totalmente de esa clave.
-- 3FN: No existen dependencias transitivas entre atributos no clave (nombre, telefono, email dependen solo de id).
CREATE TABLE IF NOT EXISTS contactos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
