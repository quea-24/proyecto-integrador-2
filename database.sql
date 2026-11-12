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
<<<<<<< HEAD
-- TABLA: ordenes_carguio (Despacho a camiones de producto terminado)
-- ------------------------------------------------------------
CREATE TABLE ordenes_carguio (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero_orden   VARCHAR(30)  NOT NULL UNIQUE,
    chofer         VARCHAR(120) NOT NULL COMMENT 'Nombre del chofer que cargo',
    placa          VARCHAR(30)  NOT NULL COMMENT 'Placa del vehiculo o camion',
    fecha_carguio  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    destino        VARCHAR(150) NULL COMMENT 'Destino o cliente',
    total_bultos   DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Cantidad de producto terminado cargado',
    total_precio   DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT 'Precio valorizado total en Bs',
    estado         ENUM('cargado','anulado') NOT NULL DEFAULT 'cargado',
    observaciones  TEXT         NULL,
    usuario_id     INT UNSIGNED NOT NULL,
    creado_en      TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP    DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- TABLA: ordenes_carguio_detalle (Items cargados)
-- ------------------------------------------------------------
CREATE TABLE ordenes_carguio_detalle (
    id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orden_carguio_id INT UNSIGNED NOT NULL,
    producto_id      INT UNSIGNED NOT NULL,
    cantidad         DECIMAL(10,2) NOT NULL COMMENT 'Cantidad de producto terminado',
    precio_unitario  DECIMAL(10,2) NOT NULL COMMENT 'Precio unitario del producto',
    subtotal         DECIMAL(10,2) NOT NULL COMMENT 'Subtotal cantidad * precio',
    FOREIGN KEY (orden_carguio_id) REFERENCES ordenes_carguio(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id)      REFERENCES productos(id)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
=======
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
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
<<<<<<< HEAD
('Administrador', '{"usuarios":["ver","crear","editar","eliminar"],"materias_primas":["ver","crear","editar","eliminar"],"productos":["ver","crear","editar","eliminar"],"produccion":["ver","crear","editar","eliminar"],"inventario":["ver","crear","editar","eliminar"],"recetas":["ver","crear","editar","eliminar"],"carguio":["ver","crear","editar","eliminar"],"reportes":["ver"]}'),
('Jefe de Produccion', '{"materias_primas":["ver","crear","editar"],"productos":["ver","crear","editar"],"produccion":["ver","crear","editar"],"inventario":["ver","crear"],"recetas":["ver","crear","editar"],"carguio":["ver","crear"],"reportes":["ver"]}'),
('Almacenero', '{"materias_primas":["ver","crear"],"productos":["ver","crear"],"inventario":["ver","crear"],"recetas":["ver"],"carguio":["ver","crear","editar"],"reportes":["ver"]}'),
('Gerente', '{"materias_primas":["ver"],"productos":["ver"],"produccion":["ver"],"inventario":["ver"],"recetas":["ver"],"carguio":["ver"],"reportes":["ver"]}'),
=======
('Administrador', '{"usuarios":["ver","crear","editar","eliminar"],"materias_primas":["ver","crear","editar","eliminar"],"productos":["ver","crear","editar","eliminar"],"produccion":["ver","crear","editar","eliminar"],"inventario":["ver","crear","editar","eliminar"],"reportes":["ver"]}'),
('Jefe de Produccion', '{"materias_primas":["ver","crear","editar"],"productos":["ver","crear","editar"],"produccion":["ver","crear","editar"],"inventario":["ver","crear"],"reportes":["ver"]}'),
('Almacenero', '{"materias_primas":["ver","crear"],"productos":["ver","crear"],"inventario":["ver","crear"],"reportes":["ver"]}'),
('Gerente', '{"materias_primas":["ver"],"productos":["ver"],"produccion":["ver"],"inventario":["ver"],"reportes":["ver"]}'),
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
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
<<<<<<< HEAD
('Harina de Trigo',      'quintal',  17.00,   4.00, 175.00),
('Harina Semolada',      'quintal',   8.00,   2.00, 210.00),
('Huevos',               'unidad', 1200.00, 300.00,   0.80),
('Sal',                  'kg',      120.00,  30.00,   1.20),
('Colorante Natural',    'kg',       15.00,   5.00,  45.00),
('Vitaminas y Minerales','kg',        5.00,   1.00, 120.00),
('Aceite Vegetal',       'lt',       50.00,  15.00,   8.50),
('Agua',                 'lt',      500.00, 100.00,   0.05),
('Fundas 250g',          'unidad', 3000.00, 500.00,   0.20),
('Fundas 400g',          'unidad', 2500.00, 500.00,   0.25),
('Fundas 500g',          'unidad', 2000.00, 500.00,   0.30),
('Fundas 1kg',           'unidad', 1500.00, 400.00,   0.45),
('Bolsas 11.34kg',       'unidad',  200.00,  50.00,   2.50),
('Cinta de Embalaje',    'unidad',   30.00,   5.00,  12.00);
=======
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
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8

-- Productos terminados
INSERT INTO productos (codigo, nombre, descripcion, unidad, precio_venta, stock_actual, stock_minimo) VALUES
('FID-500', 'Fideo Fino 500g',      'Fideo fino en bolsa de 500g',     'bolsa', 4.50, 150.00, 50.00),
('TAL-1KG', 'Tallarín 1kg',         'Tallarín grueso en bolsa de 1kg', 'bolsa', 8.00, 100.00, 30.00),
('MAC-500', 'Macarrón 500g',        'Macarrón en bolsa de 500g',       'bolsa', 4.80, 80.00,  20.00),
('FID-SOB', 'Fideo Sopa 500g',      'Fideo para sopa en bolsa 500g',   'bolsa', 4.20, 120.00, 40.00),
<<<<<<< HEAD
('BOL-FID', 'Bolsa Fideo 11.34kg',  'Bolsa mayorista de fideo fino',   'bolsa', 95.00, 30.00,  10.00),
=======
('CJA-FID', 'Caja Fideo 11.34kg',  'Caja mayorista de fideo fino',    'caja',  95.00, 30.00,  10.00),
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
('COR-400', 'Fideo Corbata 400g',   'Fideo tipo corbata en bolsa 400g','bolsa', 4.50,  60.00, 15.00),
('LET-250', 'Fideo Letras 250g',    'Fideo en letras para sopa 250g',  'bolsa', 2.80, 200.00, 50.00),
('LAS-500', 'Lasaña 500g',          'Láminas de lasaña 500g',          'bolsa', 9.50,  40.00, 10.00),
('NID-400', 'Fideo Nido 400g',      'Fideo nido de sémola 400g',       'bolsa', 5.50,  70.00, 20.00),
('CAB-250', 'Cabello de Ángel 250g','Fideo muy fino 250g',             'bolsa', 3.00, 150.00, 40.00);

<<<<<<< HEAD
-- Fórmulas (BOM): cantidades de MP por quintal (1 qq = 50kg) de producción
INSERT INTO formulas (producto_id, materia_prima_id, cantidad) VALUES
-- Fideo Fino 500g (por 1 quintal de 50kg: rinde 100 bolsas de 500g)
(1, 1, 1.0000), (1, 4, 1.0000), (1, 8, 25.0000), (1, 5, 0.0500),
-- Tallarín 1kg (por 1 quintal de 50kg: rinde 50 bolsas de 1kg)
(2, 1, 1.0000), (2, 3, 100.0000), (2, 4, 1.0000), (2, 8, 25.0000),
-- Macarrón 500g (rinde 100 bolsas de 500g)
(3, 1, 1.0000), (3, 4, 1.0000), (3, 8, 25.0000), (3, 5, 0.0500),
-- Fideo Sopa 500g (rinde 100 bolsas de 500g)
(4, 1, 1.0000), (4, 4, 1.0000), (4, 8, 25.0000), (4, 5, 0.0500),
-- Bolsa Fideo 11.34kg (rinde ~4.41 bolsas de 11.34kg)
(5, 1, 1.0000), (5, 8, 25.0000), (5, 4, 1.0000), (5, 13, 4.4100),
-- Fideo Corbata 400g (rinde 125 bolsas de 400g)
(6, 1, 1.0000), (6, 4, 1.0000), (6, 8, 25.0000), (6, 5, 0.0500),
-- Fideo Letras 250g (rinde 200 bolsas de 250g)
(7, 1, 1.0000), (7, 4, 1.0000), (7, 8, 25.0000), (7, 3, 25.0000),
-- Lasaña 500g (rinde 100 bolsas de 500g)
(8, 2, 1.0000), (8, 3, 125.0000), (8, 7, 2.5000), (8, 8, 10.0000),
-- Fideo Nido 400g (rinde 125 bolsas de 400g)
(9, 2, 1.0000), (9, 4, 1.2500), (9, 8, 25.0000), (9, 6, 0.1000),
-- Cabello de Ángel 250g (rinde 200 bolsas de 250g)
(10, 2, 1.0000), (10, 4, 1.0000), (10, 8, 25.0000), (10, 3, 50.0000);

-- Órdenes de producción de ejemplo (cantidades en quintales qq)
INSERT INTO ordenes_produccion (numero_orden, producto_id, cantidad_planificada, cantidad_producida, merma, estado, fecha_inicio, fecha_fin, usuario_id) VALUES
('OP-2026-001', 1, 5.00, 4.85, 0.15, 'completada', '2026-04-28', '2026-04-28', 2),
('OP-2026-002', 2, 4.00, 3.90, 0.10, 'completada', '2026-04-29', '2026-04-29', 2),
('OP-2026-003', 3, 3.00, 0.00, 0.00, 'planificada', '2026-05-02', NULL,         2);

-- Órdenes de carguío de ejemplo (despacho a camiones de producto terminado)
INSERT INTO ordenes_carguio (numero_orden, chofer, placa, fecha_carguio, destino, total_bultos, total_precio, estado, observaciones, usuario_id) VALUES
('OC-2026-0001', 'Roberto Mamani Condori', '2849-PXA', '2026-05-02 08:30:00', 'Distribuidora La Paz - Mercado Rodríguez', 150.00, 675.00, 'cargado', 'Cargamento de fideo fino en perfecto estado. Camión Volvo F12.', 1),
('OC-2026-0002', 'Gonzalo Vargas Flores', '1952-BKL', '2026-05-03 10:15:00', 'Agencia Cochabamba - Av. Heroínas', 80.00, 640.00, 'cargado', 'Despacho de tallarines para mayorista.', 1);

INSERT INTO ordenes_carguio_detalle (orden_carguio_id, producto_id, cantidad, precio_unitario, subtotal) VALUES
(1, 1, 150.00, 4.50, 675.00),
(2, 2, 80.00, 8.00, 640.00);
=======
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
>>>>>>> aa10a348737745bb85240164df4dee06ca9809d8
