-- GastroControl · Facturación SAR (Honduras). Respaldo antes de importar.
SET NAMES utf8mb4;

-- Datos fiscales del emisor y rango autorizado por el SAR (una fila activa).
CREATE TABLE IF NOT EXISTS config_fiscal_sar (
    id_config          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    emisor_nombre      VARCHAR(150) NOT NULL,
    emisor_rtn         VARCHAR(14)  NOT NULL,
    emisor_direccion   VARCHAR(255) NOT NULL,
    emisor_telefono    VARCHAR(30)  NULL,
    emisor_correo      VARCHAR(120) NULL,
    cai                VARCHAR(40)  NOT NULL COMMENT 'Clave de Autorización de Impresión',
    establecimiento    CHAR(3) NOT NULL DEFAULT '000',
    punto_emision      CHAR(3) NOT NULL DEFAULT '001',
    tipo_documento     CHAR(2) NOT NULL DEFAULT '01',
    rango_inicial      INT UNSIGNED NOT NULL,
    rango_final        INT UNSIGNED NOT NULL,
    correlativo_actual INT UNSIGNED NOT NULL COMMENT 'Último número emitido (rango_inicial - 1 al empezar)',
    fecha_limite       DATE NOT NULL COMMENT 'Fecha límite de emisión',
    imprenta_nombre    VARCHAR(150) NULL,
    imprenta_rtn       VARCHAR(14)  NULL,
    imprenta_fecha     DATE NULL,
    activo             TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id_config)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS facturas_sar (
    id_factura         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_solicitud       INT UNSIGNED NULL,
    numero             VARCHAR(19) NOT NULL COMMENT 'EEE-PPP-TT-CCCCCCCC',
    cai                VARCHAR(40) NOT NULL,
    rango_autorizado   VARCHAR(45) NOT NULL,
    fecha_limite       DATE NOT NULL,
    fecha_emision      DATETIME NOT NULL,
    emisor_nombre      VARCHAR(150) NOT NULL,
    emisor_rtn         VARCHAR(14)  NOT NULL,
    emisor_direccion   VARCHAR(255) NOT NULL,
    emisor_telefono    VARCHAR(30) NULL,
    emisor_correo      VARCHAR(120) NULL,
    imprenta_nombre    VARCHAR(150) NULL,
    imprenta_rtn       VARCHAR(14) NULL,
    imprenta_fecha     DATE NULL,
    cliente_nombre     VARCHAR(150) NOT NULL DEFAULT 'Consumidor Final',
    cliente_rtn        VARCHAR(20)  NULL,
    mesa               SMALLINT UNSIGNED NULL,
    descuentos         DECIMAL(12,2) NOT NULL DEFAULT 0,
    importe_exonerado  DECIMAL(12,2) NOT NULL DEFAULT 0,
    importe_exento     DECIMAL(12,2) NOT NULL DEFAULT 0,
    importe_gravado_15 DECIMAL(12,2) NOT NULL DEFAULT 0,
    importe_gravado_18 DECIMAL(12,2) NOT NULL DEFAULT 0,
    isv_15             DECIMAL(12,2) NOT NULL DEFAULT 0,
    isv_18             DECIMAL(12,2) NOT NULL DEFAULT 0,
    total              DECIMAL(12,2) NOT NULL,
    total_letras       VARCHAR(255) NOT NULL,
    orden_compra_exenta VARCHAR(40) NULL,
    constancia_exonerado VARCHAR(40) NULL,
    registro_sag       VARCHAR(40) NULL,
    estado             ENUM('emitida','anulada') NOT NULL DEFAULT 'emitida',
    PRIMARY KEY (id_factura),
    UNIQUE KEY uq_factura_numero (numero),
    UNIQUE KEY uq_factura_solicitud (id_solicitud)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS factura_sar_detalles (
    id_detalle      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_factura      INT UNSIGNED NOT NULL,
    descripcion     VARCHAR(150) NOT NULL,
    cantidad        SMALLINT UNSIGNED NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    descuento       DECIMAL(12,2) NOT NULL DEFAULT 0,
    total           DECIMAL(12,2) NOT NULL,
    tasa_isv        DECIMAL(4,2) NOT NULL DEFAULT 15.00,
    PRIMARY KEY (id_detalle),
    KEY idx_fdet_factura (id_factura),
    CONSTRAINT fk_fdet_factura FOREIGN KEY (id_factura) REFERENCES facturas_sar (id_factura) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Ejemplo (reemplaza con los datos reales de tu autorización del SAR):
-- INSERT INTO config_fiscal_sar (emisor_nombre, emisor_rtn, emisor_direccion, emisor_telefono, cai,
--   establecimiento, punto_emision, tipo_documento, rango_inicial, rango_final, correlativo_actual, fecha_limite)
-- VALUES ('Restaurante Ancestral', '08019999999999', 'Tegucigalpa, M.D.C.', '2200-0000',
--   'XXXXXX-XXXXXX-XXXXXX-XXXXXX-XXXXXX-XX', '000', '001', '01', 1, 5000, 0, '2027-12-31');
