-- SQL Schema for Database Diagram (dbdiagram.io)
-- Generated from Laravel Migrations

-- Users table
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    apellido VARCHAR(100),
    email VARCHAR(120) UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255),
    activo BOOLEAN DEFAULT 1,
    last_login TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Password reset tokens
CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255),
    created_at TIMESTAMP NULL
);

-- Failed jobs
CREATE TABLE failed_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uuid VARCHAR(255) UNIQUE,
    connection TEXT,
    queue TEXT,
    payload LONGTEXT,
    exception LONGTEXT,
    failed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Personal access tokens
CREATE TABLE personal_access_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    tokenable_type VARCHAR(255),
    tokenable_id BIGINT UNSIGNED,
    name VARCHAR(255),
    token VARCHAR(64) UNIQUE,
    abilities TEXT NULL,
    last_used_at TIMESTAMP NULL,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX personal_access_tokens_tokenable_type_tokenable_id_index (tokenable_type, tokenable_id)
);

-- Cache tables
CREATE TABLE cache (
    key VARCHAR(255) PRIMARY KEY,
    value MEDIUMTEXT,
    expiration INT
);

CREATE TABLE cache_locks (
    key VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255),
    expiration INT
);

-- Jobs tables
CREATE TABLE jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    queue VARCHAR(255),
    payload LONGTEXT,
    attempts TINYINT UNSIGNED,
    reserved_at INT UNSIGNED NULL,
    available_at INT UNSIGNED,
    created_at INT UNSIGNED,
    INDEX jobs_queue_index (queue)
);

CREATE TABLE job_batches (
    id VARCHAR(255) PRIMARY KEY,
    name VARCHAR(255),
    total_jobs INT,
    pending_jobs INT,
    failed_jobs INT,
    failed_job_ids LONGTEXT,
    options MEDIUMTEXT NULL,
    cancelled_at INT NULL,
    created_at INT,
    finished_at INT NULL
);

-- Sessions
CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT,
    last_activity INT,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Permissions tables (Spatie Laravel Permission)
CREATE TABLE permissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    guard_name VARCHAR(255),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY permissions_name_guard_name_unique (name, guard_name)
);

CREATE TABLE roles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    guard_name VARCHAR(255),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY roles_name_guard_name_unique (name, guard_name)
);

CREATE TABLE model_has_permissions (
    permission_id BIGINT UNSIGNED,
    model_type VARCHAR(255),
    model_id BIGINT UNSIGNED,
    PRIMARY KEY (permission_id, model_id, model_type),
    INDEX model_has_permissions_model_id_model_type_index (model_id, model_type),
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

CREATE TABLE model_has_roles (
    role_id BIGINT UNSIGNED,
    model_type VARCHAR(255),
    model_id BIGINT UNSIGNED,
    PRIMARY KEY (role_id, model_id, model_type),
    INDEX model_has_roles_model_id_model_type_index (model_id, model_type),
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

CREATE TABLE role_has_permissions (
    permission_id BIGINT UNSIGNED,
    role_id BIGINT UNSIGNED,
    PRIMARY KEY (permission_id, role_id),
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE
);

-- Contratos table
CREATE TABLE contratos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contratista_id BIGINT UNSIGNED,
    nombre VARCHAR(200),
    valor DECIMAL(15,2),
    descripcion TEXT NULL,
    archivo_contrato VARCHAR(255) NULL,
    estado ENUM('borrador', 'pendiente_aprobacion', 'aprobado', 'rechazado', 'en_ejecucion', 'finalizado') DEFAULT 'borrador',
    motivo_rechazo TEXT NULL,
    supervisor_id BIGINT UNSIGNED NULL,
    fecha_aprobacion TIMESTAMP NULL,
    fecha_rechazo TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX contratos_estado_index (estado),
    INDEX contratos_contratista_id_index (contratista_id),
    INDEX contratos_supervisor_id_index (supervisor_id),
    FOREIGN KEY (contratista_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Actividades table
CREATE TABLE actividades (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contrato_id BIGINT UNSIGNED,
    nombre VARCHAR(200),
    descripcion TEXT NULL,
    fecha_limite DATE NULL,
    estado ENUM('pendiente', 'en_progreso', 'completada_pendiente_validacion', 'aprobada', 'rechazada') DEFAULT 'pendiente',
    archivo_evidencia VARCHAR(255) NULL,
    observaciones_supervisor TEXT NULL,
    creado_por BIGINT UNSIGNED,
    fecha_completada TIMESTAMP NULL,
    fecha_aprobada TIMESTAMP NULL,
    fecha_rechazada TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX actividades_contrato_id_index (contrato_id),
    INDEX actividades_estado_index (estado),
    FOREIGN KEY (contrato_id) REFERENCES contratos(id) ON DELETE CASCADE,
    FOREIGN KEY (creado_por) REFERENCES users(id) ON DELETE CASCADE
);

-- Cuentas de cobro table
CREATE TABLE cuentas_cobro (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    contrato_id BIGINT UNSIGNED,
    actividad_id BIGINT UNSIGNED,
    contratista_id BIGINT UNSIGNED,
    numero_cuenta VARCHAR(50) UNIQUE,
    nombre VARCHAR(200),
    descripcion TEXT NULL,
    valor DECIMAL(15,2),
    archivo_evidencia VARCHAR(255) NULL,
    archivo_informe_cumplimiento VARCHAR(255) NULL,
    estado ENUM('pendiente_supervisor', 'aprobada_supervisor', 'rechazada_supervisor', 'pendiente_tesoreria', 'pendiente_alcalde', 'aprobada_alcalde', 'pagada', 'cuenta_por_pagar') DEFAULT 'pendiente_supervisor',
    motivo_rechazo TEXT NULL,
    supervisor_id BIGINT UNSIGNED NULL,
    fecha_aprobacion_supervisor TIMESTAMP NULL,
    fecha_rechazo_supervisor TIMESTAMP NULL,
    fecha_aprobacion_alcalde TIMESTAMP NULL,
    fecha_pago TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX cuentas_cobro_contrato_id_index (contrato_id),
    INDEX cuentas_cobro_contratista_id_index (contratista_id),
    INDEX cuentas_cobro_estado_index (estado),
    INDEX cuentas_cobro_numero_cuenta_index (numero_cuenta),
    FOREIGN KEY (contrato_id) REFERENCES contratos(id) ON DELETE CASCADE,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE CASCADE,
    FOREIGN KEY (contratista_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (supervisor_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Ordenes de pago table
CREATE TABLE ordenes_pago (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cuenta_cobro_id BIGINT UNSIGNED,
    numero_orden VARCHAR(50) UNIQUE,
    valor DECIMAL(15,2),
    concepto TEXT NULL,
    estado ENUM('pendiente_alcalde', 'aprobada_alcalde', 'rechazada_alcalde', 'validando_fondos', 'fondos_disponibles', 'sin_fondos', 'pagada') DEFAULT 'pendiente_alcalde',
    creado_por BIGINT UNSIGNED,
    alcalde_id BIGINT UNSIGNED NULL,
    tiene_fondos BOOLEAN NULL,
    observaciones TEXT NULL,
    fecha_aprobacion_alcalde TIMESTAMP NULL,
    fecha_validacion_fondos TIMESTAMP NULL,
    fecha_pago TIMESTAMP NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX ordenes_pago_cuenta_cobro_id_index (cuenta_cobro_id),
    INDEX ordenes_pago_estado_index (estado),
    INDEX ordenes_pago_numero_orden_index (numero_orden),
    FOREIGN KEY (cuenta_cobro_id) REFERENCES cuentas_cobro(id) ON DELETE CASCADE,
    FOREIGN KEY (creado_por) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (alcalde_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Pagos table
CREATE TABLE pagos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orden_pago_id BIGINT UNSIGNED,
    cuenta_cobro_id BIGINT UNSIGNED,
    numero_comprobante VARCHAR(100) UNIQUE,
    valor_pagado DECIMAL(15,2),
    metodo_pago VARCHAR(100) NULL,
    archivo_comprobante VARCHAR(255) NULL,
    observaciones TEXT NULL,
    fecha_pago DATE,
    procesado_por BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX pagos_orden_pago_id_index (orden_pago_id),
    INDEX pagos_cuenta_cobro_id_index (cuenta_cobro_id),
    INDEX pagos_numero_comprobante_index (numero_comprobante),
    FOREIGN KEY (orden_pago_id) REFERENCES ordenes_pago(id) ON DELETE CASCADE,
    FOREIGN KEY (cuenta_cobro_id) REFERENCES cuentas_cobro(id) ON DELETE CASCADE,
    FOREIGN KEY (procesado_por) REFERENCES users(id) ON DELETE CASCADE
);

-- Cuentas por pagar table
CREATE TABLE cuentas_por_pagar (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    orden_pago_id BIGINT UNSIGNED,
    cuenta_cobro_id BIGINT UNSIGNED,
    contratista_id BIGINT UNSIGNED,
    numero_cuenta_pagar VARCHAR(50) UNIQUE,
    valor_pendiente DECIMAL(15,2),
    estado ENUM('pendiente', 'pagada_parcial', 'pagada_total', 'cancelada') DEFAULT 'pendiente',
    fecha_estimada_pago DATE NULL,
    motivo TEXT NULL,
    observaciones TEXT NULL,
    creado_por BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,
    INDEX cuentas_por_pagar_orden_pago_id_index (orden_pago_id),
    INDEX cuentas_por_pagar_cuenta_cobro_id_index (cuenta_cobro_id),
    INDEX cuentas_por_pagar_contratista_id_index (contratista_id),
    INDEX cuentas_por_pagar_estado_index (estado),
    FOREIGN KEY (orden_pago_id) REFERENCES ordenes_pago(id) ON DELETE CASCADE,
    FOREIGN KEY (cuenta_cobro_id) REFERENCES cuentas_cobro(id) ON DELETE CASCADE,
    FOREIGN KEY (contratista_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (creado_por) REFERENCES users(id) ON DELETE CASCADE
);

-- Historial de estados table
CREATE TABLE historial_estados (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    modelo_tipo VARCHAR(255),
    modelo_id BIGINT UNSIGNED,
    estado_anterior VARCHAR(100) NULL,
    estado_nuevo VARCHAR(100),
    observaciones TEXT NULL,
    usuario_id BIGINT UNSIGNED,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX historial_estados_modelo_tipo_modelo_id_index (modelo_tipo, modelo_id),
    INDEX historial_estados_usuario_id_index (usuario_id),
    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
);
