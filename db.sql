-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS OMAR5AV;
GO

-- Usar la base de datos
USE OMAR5AV;
GO

-- Crear la tabla usuarios con mejoras
CREATE TABLE usuarios (
    id INT IDENTITY(1,1) PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    fecha_creacion DATETIME DEFAULT GETDATE()
);
GO

-- Insertar usuario de prueba con contraseña encriptada
INSERT INTO usuarios (usuario, contrasena)
VALUES ('admin', CONVERT(VARCHAR(64), HASHBYTES('SHA2_256', '12345'), 2));
GO