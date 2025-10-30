-- Crear base de datos
CREATE DATABASE comida;
USE comida;

-- =========================
-- 🥗 TABLA DE ROLES
-- =========================
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_rol VARCHAR(50) NOT NULL UNIQUE
);

-- Insertar roles por defecto
INSERT INTO roles (nombre_rol) VALUES ('usuario'), ('administrador');

-- =========================
-- 👤 TABLA DE USUARIOS
-- =========================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id)
);

-- =========================
-- 💬 TABLA DE SUGERENCIAS
-- =========================
CREATE TABLE sugerencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    titulo VARCHAR(100) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

-- =========================
-- 🔧 OPCIONAL: USUARIOS DE PRUEBA
-- =========================
-- Puedes ejecutar esto para tener algunos registros iniciales

INSERT INTO usuarios (nombre, usuario, correo, contrasena, id_rol)
VALUES 
('Ana Pérez', 'ana', 'ana@correo.com', '$2y$10$123456789012345678901uO4eFi2KczwYo.ZFiD6xJiVuFZC47h6e', 1),
('Carlos López', 'carlos', 'carlos@correo.com', '$2y$10$123456789012345678901uO4eFi2KczwYo.ZFiD6xJiVuFZC47h6e', 2);

-- (Nota: las contraseñas están encriptadas solo de ejemplo, puedes crear las tuyas)
