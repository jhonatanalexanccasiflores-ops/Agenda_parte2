CREATE DATABASE IF NOT EXISTS agenda;
USE agenda;

CREATE TABLE direcciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(120),
    direccion VARCHAR(200),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO direcciones (nombre, apellido, telefono, correo, direccion)
VALUES
('Juan', 'Pérez', '987654321', 'juan@gmail.com', 'Av. Los Incas 123'),
('Ana', 'García', '999888777', 'ana@gmail.com', 'Calle Lima 456'),
('Luis', 'Torres', '955444333', 'luis@gmail.com', 'Jr. Arequipa 789');

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
	rol VARCHAR(50) NOT NULL,
    ultimo_acceso DATETIME,
    estado ENUM('ACTIVO','INACTIVO') DEFAULT 'INACTIVO'
);
INSERT INTO usuarios (nombre, apellido, usuario, password, rol, estado)
VALUES
('Jhonatan', 'Anccasi flores', 'jhonatan', 'Alex6094', 'ADMIN', 'ACTIVO'),
('María', 'Lopez', 'mlopez', '123456', 'USUARIO', 'ACTIVO'),
('José', 'Quispe', 'jquispe', '123456', 'USUARIO', 'INACTIVO');