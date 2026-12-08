-- Restaurante Ancestral · tablas del portal de clientes (registro e inicio de sesión)
-- Base de datos: gastrocontrol_db. Haz respaldo antes de importar.
-- Si GastroControl ya tiene una tabla `clientes`, NO la sobrescribas: este script usa
-- CREATE TABLE IF NOT EXISTS, pero verifica que tenga las columnas indicadas.
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS clientes (
    id_cliente      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre_completo VARCHAR(150) NOT NULL,
    telefono        VARCHAR(30)  NULL,
    email           VARCHAR(120) NULL,
    dni_rtn         VARCHAR(20)  NULL,
    PRIMARY KEY (id_cliente),
    KEY idx_clientes_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS cuentas_cliente (
    id_cuenta      BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_cliente     BIGINT UNSIGNED NOT NULL,
    email          VARCHAR(120) NOT NULL,
    password_hash  VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    PRIMARY KEY (id_cuenta),
    UNIQUE KEY uq_cuentas_email (email),
    UNIQUE KEY uq_cuentas_cliente (id_cliente),
    CONSTRAINT fk_cuentas_cliente FOREIGN KEY (id_cliente) REFERENCES clientes (id_cliente) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS password_reset_tokens (
    email      VARCHAR(255) NOT NULL,
    token      VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
