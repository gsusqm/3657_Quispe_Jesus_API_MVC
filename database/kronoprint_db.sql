-- =====================================================================
-- PROYECTO      : KronoPrint - Sistema Administrativo de Imprenta
-- CURSO         : Programación Web Básica (2026-20)
-- NRC           : 3657
-- ESTUDIANTE    : Jesus Quispe Mallma
-- ENTREGA       : Proceso de Aprendizaje 4 - API REST con arquitectura MVC
-- MOTOR         : MySQL 8.0 / MariaDB 10.4
-- DESCRIPCIÓN   : Script de creación de la base de datos, tablas,
--                 restricciones, índices, datos de prueba y
--                 procedimiento almacenado utilizados por la API.
-- =====================================================================

DROP DATABASE IF EXISTS kronoprint_db;

CREATE DATABASE kronoprint_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE kronoprint_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- =====================================================================
-- 1. CATEGORÍAS
-- =====================================================================

CREATE TABLE categorias (
    id_categoria INT          NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(50)  NOT NULL,
    descripcion  VARCHAR(200) DEFAULT NULL,
    estado       TINYINT(1)   NOT NULL DEFAULT 1,

    PRIMARY KEY (id_categoria),
    UNIQUE KEY uk_categorias_nombre (nombre)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 2. PRODUCTOS
-- =====================================================================

CREATE TABLE productos (
    id_producto  INT            NOT NULL AUTO_INCREMENT,
    id_categoria INT            NOT NULL,
    nombre       VARCHAR(100)   NOT NULL,
    descripcion  TEXT           DEFAULT NULL,
    precio       DECIMAL(10, 2) NOT NULL,
    stock        INT            NOT NULL DEFAULT 0,
    estado       TINYINT(1)     NOT NULL DEFAULT 1,

    PRIMARY KEY (id_producto),
    KEY idx_productos_nombre (nombre),
    KEY idx_productos_categoria (id_categoria),

    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (id_categoria) REFERENCES categorias (id_categoria)
        ON UPDATE CASCADE,

    CONSTRAINT chk_productos_precio CHECK (precio >= 0),
    CONSTRAINT chk_productos_stock  CHECK (stock >= 0)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 3. CLIENTES
-- =====================================================================

CREATE TABLE clientes (
    id_cliente      INT          NOT NULL AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    telefono        VARCHAR(20)  DEFAULT NULL,
    correo          VARCHAR(100) NOT NULL,
    fecha_registro  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_cliente),
    UNIQUE KEY uk_clientes_correo (correo),
    KEY idx_clientes_correo (correo)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 4. ESTADOS DE PEDIDO
-- =====================================================================

CREATE TABLE estados_pedido (
    id_estado     INT         NOT NULL AUTO_INCREMENT,
    nombre_estado VARCHAR(30) NOT NULL,

    PRIMARY KEY (id_estado),
    UNIQUE KEY uk_estados_nombre (nombre_estado)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 5. PEDIDOS
-- =====================================================================

CREATE TABLE pedidos (
    id_pedido    INT            NOT NULL AUTO_INCREMENT,
    id_cliente   INT            NOT NULL,
    id_estado    INT            NOT NULL,
    fecha_pedido DATETIME       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total        DECIMAL(10, 2) NOT NULL DEFAULT 0.00,

    PRIMARY KEY (id_pedido),
    KEY idx_pedidos_fecha (fecha_pedido),
    KEY idx_pedidos_cliente (id_cliente),
    KEY idx_pedidos_estado (id_estado),

    CONSTRAINT fk_pedidos_cliente
        FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente)
        ON UPDATE CASCADE,

    CONSTRAINT fk_pedidos_estado
        FOREIGN KEY (id_estado) REFERENCES estados_pedido (id_estado)
        ON UPDATE CASCADE,

    CONSTRAINT chk_pedidos_total CHECK (total >= 0)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 6. DETALLE DE PEDIDOS
--    El subtotal es una columna generada: cantidad * precio_unitario
-- =====================================================================

CREATE TABLE detalle_pedidos (
    id_detalle      INT            NOT NULL AUTO_INCREMENT,
    id_pedido       INT            NOT NULL,
    id_producto     INT            NOT NULL,
    cantidad        INT            NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    subtotal        DECIMAL(10, 2) GENERATED ALWAYS AS (cantidad * precio_unitario) STORED,

    PRIMARY KEY (id_detalle),
    KEY idx_detalle_pedido (id_pedido),
    KEY idx_detalle_producto (id_producto),

    CONSTRAINT fk_detalle_pedido
        FOREIGN KEY (id_pedido) REFERENCES pedidos (id_pedido)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    CONSTRAINT fk_detalle_producto
        FOREIGN KEY (id_producto) REFERENCES productos (id_producto)
        ON UPDATE CASCADE,

    CONSTRAINT chk_detalle_cantidad CHECK (cantidad > 0),
    CONSTRAINT chk_detalle_precio   CHECK (precio_unitario >= 0)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

-- =====================================================================
-- 7. USUARIOS DEL PANEL ADMINISTRATIVO
--    Se utiliza únicamente para validar el inicio de sesión (login).
-- =====================================================================

CREATE TABLE usuarios (
    id_usuario     INT          NOT NULL AUTO_INCREMENT,
    nombres        VARCHAR(100) NOT NULL,
    apellidos      VARCHAR(100) NOT NULL,
    email          VARCHAR(150) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    rol            VARCHAR(20)  NOT NULL DEFAULT 'Admin',
    estado         TINYINT(1)   NOT NULL DEFAULT 1,
    fecha_creacion DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id_usuario),
    UNIQUE KEY uk_usuarios_email (email)
) ENGINE = InnoDB
  DEFAULT CHARSET = utf8mb4
  COLLATE = utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================================
-- DATOS DE PRUEBA
-- =====================================================================

INSERT INTO categorias (id_categoria, nombre, descripcion, estado) VALUES
(1, 'Polos Hombre',   'Polos 100% algodón reactivo para hombre',       1),
(2, 'Polos Mujer',    'Polos corte princesa y oversize para mujer',    1),
(3, 'Casacas',        'Hoodies y casacas de franela reactiva',         1),
(4, 'Servicios DTF',  'Impresión directa a film por metro',            1),
(5, 'Merchandising',  'Tazas, gorras y lanyards sublimados',           1);

INSERT INTO productos (id_producto, id_categoria, nombre, descripcion, precio, stock) VALUES
(1, 1, 'Polo Clásico Blanco',            'Polo cuello redondo ideal para DTF',          45.00, 100),
(2, 2, 'Polo Oversize Negro',            'Polo urbano con caída pesada',                55.00,  80),
(3, 3, 'Hoodie Premium',                 'Casaca con capucha y bolsillo canguro',       89.00,  50),
(4, 4, 'Metro de DTF (Subida propia)',   'Impresión DTF ancho 60 cm',                   35.00, 500),
(5, 5, 'Taza Blanca 11 oz',              'Taza de cerámica para sublimación',           15.00, 200),
(6, 1, 'Polo Deportivo Dryfit',          'Polo transpirable para sublimación',          30.00, 120);

INSERT INTO clientes (id_cliente, nombre_completo, telefono, correo) VALUES
(1, 'Juan Pérez',   '987654321', 'juan.perez@empresa.com'),
(2, 'María Gómez',  '912345678', 'maria.gomez@gmail.com'),
(3, 'Carlos Ruiz',  '999888777', 'cruiz@taller.pe'),
(4, 'Ana Silva',    '945612378', 'ana.silva@hotmail.com');

INSERT INTO estados_pedido (id_estado, nombre_estado) VALUES
(1, 'Pendiente de Pago'),
(2, 'En Producción'),
(3, 'Listo para Entrega'),
(4, 'Entregado'),
(5, 'Cancelado');

INSERT INTO pedidos (id_pedido, id_cliente, id_estado, total) VALUES
(1, 1, 2, 210.00),
(2, 2, 4, 110.00),
(3, 3, 1, 205.00),
(4, 4, 3,  89.00);

INSERT INTO detalle_pedidos (id_detalle, id_pedido, id_producto, cantidad, precio_unitario) VALUES
(1, 1, 1, 4, 45.00),
(2, 2, 2, 2, 55.00),
(3, 3, 4, 5, 35.00),
(4, 4, 3, 1, 89.00),
(5, 1, 5, 2, 15.00),
(6, 3, 6, 1, 30.00);

-- Usuario de demostración para el panel administrativo
-- Correo: admin@kronoprint.pe  |  Contraseña: KronoPrint2026
INSERT INTO usuarios (id_usuario, nombres, apellidos, email, password_hash, rol) VALUES
(1, 'Jesus', 'Quispe Mallma', 'admin@kronoprint.pe', '$2y$10$oDru9xFiTyiKLy96e13JF.CFJDmUbbh4nHavTcXcpTOU9zv7jRVf6', 'Admin');

-- =====================================================================
-- PROCEDIMIENTO ALMACENADO
-- Devuelve el historial de compras de un cliente: pedido, fecha,
-- estado y total facturado.
-- =====================================================================

DROP PROCEDURE IF EXISTS sp_obtener_historial_cliente;

DELIMITER $$

CREATE PROCEDURE sp_obtener_historial_cliente (IN p_id_cliente INT)
BEGIN
    SELECT
        c.nombre_completo                          AS Cliente,
        p.id_pedido                                AS Nro_Pedido,
        DATE_FORMAT(p.fecha_pedido, '%d/%m/%Y')    AS Fecha,
        e.nombre_estado                            AS Estado,
        p.total                                    AS Total_Facturado
    FROM pedidos p
    INNER JOIN clientes c       ON p.id_cliente = c.id_cliente
    INNER JOIN estados_pedido e ON p.id_estado  = e.id_estado
    WHERE p.id_cliente = p_id_cliente
    ORDER BY p.fecha_pedido DESC;
END$$

DELIMITER ;

-- =====================================================================
-- VERIFICACIÓN RÁPIDA
-- =====================================================================

SELECT 'Base de datos kronoprint_db creada correctamente' AS Resultado;
SELECT COUNT(*) AS total_categorias FROM categorias;
SELECT COUNT(*) AS total_productos  FROM productos;
SELECT COUNT(*) AS total_clientes   FROM clientes;
SELECT COUNT(*) AS total_estados    FROM estados_pedido;
SELECT COUNT(*) AS total_pedidos    FROM pedidos;
SELECT COUNT(*) AS total_detalles   FROM detalle_pedidos;
