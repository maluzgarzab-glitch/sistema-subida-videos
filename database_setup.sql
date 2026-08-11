-- Script para crear la base de datos y tablas
-- Ejecutar en MySQL

-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS video_upload_system;
USE video_upload_system;

-- Tabla de usuarios
CREATE TABLE usuarios (
    usuario VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de videos
CREATE TABLE videos (
    id_video INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    path_video VARCHAR(500) NOT NULL,
    nombre_video VARCHAR(200) NOT NULL,
    type VARCHAR(100),
    content_type VARCHAR(100),
    fecha_subida TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario) REFERENCES usuarios(usuario) ON DELETE CASCADE
);

-- Insertar datos de ejemplo
INSERT INTO usuarios (usuario, password, nombre) VALUES 
('admin', 'admin123', 'Administrador'),
('usuario1', 'password123', 'Juan Pérez'),
('test', 'test123', 'Usuario de Prueba');

-- Mostrar las tablas creadas
SHOW TABLES;
SELECT * FROM usuarios;
