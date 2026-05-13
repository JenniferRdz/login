-- 1. Crea la base de datos
IF NOT EXISTS (SELECT * FROM sys.databases WHERE name = 'SistemaRedes')
BEGIN
    CREATE DATABASE SistemaRedes;
END
GO

USE SistemaRedes;
GO

-- 2. Crea la tabla de usuarios si no existe
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[Usuarios]') AND type in (N'U'))
BEGIN
    CREATE TABLE Usuarios (
        id INT PRIMARY KEY IDENTITY(1,1),
        usuario VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL, -- El hash de la clave es largo
        nombre VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE,
        fecha_registro DATETIME DEFAULT GETDATE()
    );
END
GO
