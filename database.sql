-- ============================================================
--  SISTEMA DE INFORMACIÓN INTEGRADO - INDUSTRIA Q DÍAZ
--  Base de Datos MySQL
--  Arquitectura: MVC + POO | PHP 8+
-- ============================================================

CREATE DATABASE IF NOT EXISTS sistema_qdiaz CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_qdiaz;

-- ------------------------------------------------------------
-- TABLA: roles
-- ------------------------------------------------------------
CREATE TABLE roles (
    id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre     VARCHAR(50)  NOT NULL UNIQUE,
    permisos   JSON         NOT NULL COMMENT 'JSON con permisos por módulo',
    creado_en  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: usuarios
-- ------------------------------------------------------------
CREATE TABLE usuarios (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre       VARCHAR(100) NOT NULL,
    username     VARCHAR(50)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL COMMENT 'Hash bcrypt',
    rol_id       INT UNSIGNED NOT NULL,
    activo       TINYINT(1)   DEFAULT 1,
    creado_en    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: materias_primas
-- ------------------------------------------------------------
CREATE TABLE materias_primas (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre          VARCHAR(100)     NOT NULL,
    unidad          VARCHAR(20)      NOT NULL COMMENT 'kg, lt, unidad',
    stock_actual    DECIMAL(10,2)    NOT NULL DEFAULT 0,
    stock_minimo    DECIMAL(10,2)    NOT NULL DEFAULT 0,
    precio_unitario DECIMAL(10,2)    NOT NULL DEFAULT 0,
    activo          TINYINT(1)       DEFAULT 1,
    creado_en       TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    actualizado_en  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: productos (terminados)
-- ------------------------------------------------------------
CREATE TABLE productos (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo          VARCHAR(20)      NOT NULL UNIQUE,
    nombre          VARCHAR(100)     NOT NULL,
    descripcion     TEXT,
    unidad          VARCHAR(20)      NOT NULL DEFAULT 'kg',
    precio_venta    DECIMAL(10,2)    NOT NULL DEFAULT 0,
    stock_actual    DECIMAL(10,2)    NOT NULL DEFAULT 0,
    stock_minimo    DECIMAL(10,2)    NOT NULL DEFAULT 0,
    activo          TINYINT(1)       DEFAULT 1,
    creado_en       TIMESTAMP        DEFAULT CURRENT_TIMESTAMP,
    actualizado_en  TIMESTAMP        DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: formulas (BOM - Bill of Materials)
-- Receta de cada producto: qué materias primas y en qué cantidad
-- ------------------------------------------------------------
CREATE TABLE formulas (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id      INT UNSIGNED NOT NULL,
    materia_prima_id INT UNSIGNED NOT NULL,
    cantidad         DECIMAL(10,4) NOT NULL COMMENT 'Cantidad por kg de producto',
    FOREIGN KEY (producto_id)      REFERENCES productos(id)      ON DELETE CASCADE,
    FOREIGN KEY (materia_prima_id) REFERENCES materias_primas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: ordenes_produccion
-- ------------------------------------------------------------
CREATE TABLE ordenes_produccion (
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_orden        VARCHAR(20)  NOT NULL UNIQUE,
    producto_id         INT UNSIGNED NOT NULL,
    cantidad_planificada DECIMAL(10,2) NOT NULL,
    cantidad_producida  DECIMAL(10,2) DEFAULT 0,
    merma               DECIMAL(10,2) DEFAULT 0,
    estado              ENUM('planificada','en_proceso','completada','cancelada') DEFAULT 'planificada',
    fecha_inicio        DATE         NOT NULL,
    fecha_fin           DATE,
    observaciones       TEXT,
    usuario_id          INT UNSIGNED NOT NULL,
    creado_en           TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    actualizado_en      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (usuario_id)  REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: movimientos_inventario
-- Entradas y salidas de materias primas y productos terminados
-- ------------------------------------------------------------
CREATE TABLE movimientos_inventario (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tipo_item        ENUM('materia_prima','producto') NOT NULL,
    item_id          INT UNSIGNED    NOT NULL,
    tipo_movimiento  ENUM('entrada','salida')         NOT NULL,
    cantidad         DECIMAL(10,2)   NOT NULL,
    motivo           VARCHAR(100)    NOT NULL COMMENT 'compra, produccion, venta, ajuste',
    referencia_id    INT UNSIGNED    NULL COMMENT 'ID de orden de produccion si aplica',
    usuario_id       INT UNSIGNED    NOT NULL,
    observaciones    TEXT,
    creado_en        TIMESTAMP       DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: log_auditoria  (RF-14)
-- ------------------------------------------------------------
CREATE TABLE log_auditoria (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT UNSIGNED NOT NULL,
    accion      VARCHAR(100) NOT NULL,
    modulo      VARCHAR(50)  NOT NULL,
    descripcion TEXT,
    ip          VARCHAR(45),
    creado_en   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ============================================================
-- DATOS INICIALES
-- ============================================================

-- Roles
INSERT INTO roles (nombre, permisos) VALUES
('Administrador', '{"usuarios":["ver","crear","editar","eliminar"],"materias_primas":["ver","crear","editar","eliminar"],"productos":["ver","crear","editar","eliminar"],"produccion":["ver","crear","editar","eliminar"],"inventario":["ver","crear","editar","eliminar"],"reportes":["ver"]}'),
('Jefe de Produccion', '{"materias_primas":["ver","crear","editar"],"productos":["ver","crear","editar"],"produccion":["ver","crear","editar"],"inventario":["ver","crear"],"reportes":["ver"]}'),
('Almacenero', '{"materias_primas":["ver","crear"],"productos":["ver","crear"],"inventario":["ver","crear"],"reportes":["ver"]}'),
('Gerente', '{"materias_primas":["ver"],"productos":["ver"],"produccion":["ver"],"inventario":["ver"],"reportes":["ver"]}'),
('Operario', '{"produccion":["ver"]}');

-- Usuario admin por defecto (password: password)
INSERT INTO usuarios (nombre, username, password, rol_id) VALUES
('Administrador Sistema', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
('Carlos Quea', 'cquea', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 2),
('Almacen Q Diaz', 'almacen', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 3),
('Gerente General', 'gerente', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 4),
('Operario Uno', 'operario', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 5);

-- Materias primas base de "Q Díaz"
INSERT INTO materias_primas (nombre, unidad, stock_actual, stock_minimo, precio_unitario) VALUES
('Harina de Trigo',      'kg',      850.00, 200.00, 3.50),
('Harina Semolada',      'kg',      400.00, 100.00, 4.20),
('Huevos',               'unidad', 1200.00, 300.00, 0.80),
('Sal',                  'kg',      120.00,  30.00, 1.20),
('Colorante Natural',    'kg',       15.00,   5.00, 45.00),
('Vitaminas y Minerales','kg',        5.00,   1.00, 120.00),
('Aceite Vegetal',       'lt',       50.00,  15.00, 8.50),
('Agua',                 'lt',      500.00, 100.00, 0.05),
('Fundas 250g',          'unidad', 3000.00, 500.00, 0.20),
('Fundas 400g',          'unidad', 2500.00, 500.00, 0.25),
('Fundas 500g',          'unidad', 2000.00, 500.00, 0.30),
('Fundas 1kg',           'unidad', 1500.00, 400.00, 0.45),
('Cajas 11.34kg',        'unidad',  200.00,  50.00, 2.50),
('Cinta de Embalaje',    'unidad',   30.00,   5.00, 12.00);

-- Productos terminados
INSERT INTO productos (codigo, nombre, descripcion, unidad, precio_venta, stock_actual, stock_minimo) VALUES
('FID-500', 'Fideo Fino 500g',      'Fideo fino en bolsa de 500g',     'bolsa', 4.50, 150.00, 50.00),
('TAL-1KG', 'Tallarín 1kg',         'Tallarín grueso en bolsa de 1kg', 'bolsa', 8.00, 100.00, 30.00),
('MAC-500', 'Macarrón 500g',        'Macarrón en bolsa de 500g',       'bolsa', 4.80, 80.00,  20.00),
('FID-SOB', 'Fideo Sopa 500g',      'Fideo para sopa en bolsa 500g',   'bolsa', 4.20, 120.00, 40.00),
('CJA-FID', 'Caja Fideo 11.34kg',  'Caja mayorista de fideo fino',    'caja',  95.00, 30.00,  10.00),
('COR-400', 'Fideo Corbata 400g',   'Fideo tipo corbata en bolsa 400g','bolsa', 4.50,  60.00, 15.00),
('LET-250', 'Fideo Letras 250g',    'Fideo en letras para sopa 250g',  'bolsa', 2.80, 200.00, 50.00),
('LAS-500', 'Lasaña 500g',          'Láminas de lasaña 500g',          'bolsa', 9.50,  40.00, 10.00),
('NID-400', 'Fideo Nido 400g',      'Fideo nido de sémola 400g',       'bolsa', 5.50,  70.00, 20.00),
('CAB-250', 'Cabello de Ángel 250g','Fideo muy fino 250g',             'bolsa', 3.00, 150.00, 40.00);

-- Fórmulas (BOM): cantidades de MP por kg de producto terminado
INSERT INTO formulas (producto_id, materia_prima_id, cantidad) VALUES
-- Fideo Fino (por kg): 0.95kg harina, 0.02kg sal, 0.5lt agua, 0.001kg colorante
(1, 1, 0.475), (1, 4, 0.010), (1, 8, 0.250), (1, 5, 0.0005),
-- Tallarín (por kg): 0.90kg harina, 2 huevos, 0.02kg sal, 0.5lt agua
(2, 1, 0.900), (2, 3, 2.000), (2, 4, 0.020), (2, 8, 0.500),
-- Macarrón (por kg): similar a fideo
(3, 1, 0.480), (3, 4, 0.010), (3, 8, 0.260), (3, 5, 0.0005),
-- Fideo Sopa
(4, 1, 0.460), (4, 4, 0.010), (4, 8, 0.240), (4, 5, 0.0005),
-- Caja Fideo 11.34kg (por kg): 0.95kg harina, 0.5lt agua
(5, 1, 0.950), (5, 8, 0.500), (5, 4, 0.020), (5, 13, 0.088),
-- Fideo Corbata 400g
(6, 1, 0.480), (6, 4, 0.010), (6, 8, 0.260), (6, 5, 0.0005),
-- Fideo Letras 250g
(7, 1, 0.480), (7, 4, 0.010), (7, 8, 0.260), (7, 3, 0.500),
-- Lasaña (por kg): semolada, huevos, aceite
(8, 2, 0.850), (8, 3, 3.000), (8, 7, 0.050), (8, 8, 0.200),
-- Fideo Nido (por kg)
(9, 2, 0.900), (9, 4, 0.015), (9, 8, 0.300), (9, 6, 0.001),
-- Cabello de Ángel 250g
(10, 2, 0.850), (10, 4, 0.010), (10, 8, 0.300), (10, 3, 1.000);

-- Órdenes de producción de ejemplo
INSERT INTO ordenes_produccion (numero_orden, producto_id, cantidad_planificada, cantidad_producida, merma, estado, fecha_inicio, fecha_fin, usuario_id) VALUES
('OP-2026-001', 1, 100.00, 97.50, 2.50, 'completada', '2026-04-28', '2026-04-28', 2),
('OP-2026-002', 2, 80.00,  78.00, 2.00, 'completada', '2026-04-29', '2026-04-29', 2),
('OP-2026-003', 3, 60.00,  0.00,  0.00, 'planificada', '2026-05-02', NULL,         2);
