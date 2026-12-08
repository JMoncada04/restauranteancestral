-- Restaurante Ancestral · menú, pedidos del portal y facturación SAR
-- Base de datos: gastrocontrol_db (MariaDB 10.4, utf8mb4_general_ci)
-- Haz un respaldo antes de importar. Todas las sentencias usan IF NOT EXISTS.
-- IMPORTANTE: si GastroControl ya tiene tablas de categorías/platillos con otros
-- nombres, NO importes las dos primeras tablas: ajusta $table y las columnas de
-- app/Models/CategoriaMenu.php y app/Models/Platillo.php.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS categorias_menu (
    id_categoria INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre       VARCHAR(80)  NOT NULL,
    orden        SMALLINT     NOT NULL DEFAULT 0,
    activa       TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS platillos (
    id_platillo  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_categoria INT UNSIGNED NOT NULL,
    nombre       VARCHAR(120) NOT NULL,
    descripcion  TEXT NULL,
    precio       DECIMAL(10,2) NOT NULL,
    -- Tasa de ISV del platillo: 15.00, 18.00 (bebidas alcohólicas) o 0.00 (exento).
    tasa_isv     DECIMAL(4,2) NOT NULL DEFAULT 15.00,
    imagen       VARCHAR(255) NULL COMMENT 'Ruta relativa a storage/app/public',
    disponible   TINYINT(1)   NOT NULL DEFAULT 1,
    PRIMARY KEY (id_platillo),
    KEY idx_platillos_categoria (id_categoria),
    KEY idx_platillos_disponible (disponible, nombre),
    CONSTRAINT fk_platillos_categoria FOREIGN KEY (id_categoria) REFERENCES categorias_menu (id_categoria)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Solicitud (comanda) enviada por el cliente desde el portal.
-- id_cliente no lleva clave foránea para no depender del tipo de clientes.id_cliente.
CREATE TABLE IF NOT EXISTS solicitudes_pedido (
    id_solicitud   INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_cliente     BIGINT UNSIGNED NOT NULL,
    mesa           SMALLINT UNSIGNED NOT NULL,
    estado         ENUM('pendiente','aprobada','rechazada','cancelada') NOT NULL DEFAULT 'pendiente',
    notas          VARCHAR(255) NULL,
    total          DECIMAL(10,2) NOT NULL,
    token_envio    CHAR(36) NOT NULL,
    motivo_rechazo VARCHAR(255) NULL,
    creado_en      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    resuelto_en    DATETIME NULL,
    id_comanda     INT UNSIGNED NULL COMMENT 'Se llena cuando GastroControl crea la comanda',
    PRIMARY KEY (id_solicitud),
    UNIQUE KEY uq_solicitud_token (token_envio),
    KEY idx_solicitud_cliente (id_cliente, creado_en),
    KEY idx_solicitud_estado (estado, creado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS solicitud_detalles (
    id_detalle      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_solicitud    INT UNSIGNED NOT NULL,
    id_platillo     INT UNSIGNED NOT NULL,
    nombre          VARCHAR(120) NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    cantidad        SMALLINT UNSIGNED NOT NULL,
    subtotal        DECIMAL(10,2) NOT NULL,
    nota            VARCHAR(160) NULL,
    PRIMARY KEY (id_detalle),
    KEY idx_detalle_solicitud (id_solicitud),
    CONSTRAINT fk_detalle_solicitud FOREIGN KEY (id_solicitud) REFERENCES solicitudes_pedido (id_solicitud) ON DELETE CASCADE,
    CONSTRAINT fk_detalle_platillo FOREIGN KEY (id_platillo) REFERENCES platillos (id_platillo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
