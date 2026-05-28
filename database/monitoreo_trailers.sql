DROP DATABASE IF EXISTS monitoreo_trailers;

CREATE DATABASE monitoreo_trailers
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE monitoreo_trailers;

-- =====================================================
-- TABLA USUARIOS
-- =====================================================

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'operador', 'monitor', 'chofer') NOT NULL,
    telefono VARCHAR(20),
    correo VARCHAR(100),
    telegram_chat_id VARCHAR(100) NULL,
    activo TINYINT DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Usuario admin inicial
-- Usuario: admin
-- Contraseña: admin123

INSERT INTO usuarios (
    nombre,
    usuario,
    password,
    rol,
    telefono,
    correo,
    telegram_chat_id,
    activo
)
VALUES (
    'Administrador',
    'admin',
    '$2y$12$SG9x2S3eMfL4e2pL2XCHPO1q9vfKac2jDxOg7J3fTcObSNALtWDSK',
    'admin',
    '0000000000',
    'admin@sistema.com',
    NULL,
    1
);

-- =====================================================
-- TABLAS DE PERFILES POR ROL
-- =====================================================

CREATE TABLE choferes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    licencia VARCHAR(50),
    experiencia_anios INT DEFAULT 0,
    activo TINYINT DEFAULT 1,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE monitores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    turno VARCHAR(50),
    activo TINYINT DEFAULT 1,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

CREATE TABLE operadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL UNIQUE,
    activo TINYINT DEFAULT 1,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================================
-- TABLA RUTAS
-- =====================================================

CREATE TABLE rutas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    origen VARCHAR(150) NOT NULL,
    destino VARCHAR(150) NOT NULL,
    distancia_km DECIMAL(10,2) NOT NULL,
    tiempo_estimado VARCHAR(100) NOT NULL,
    descripcion TEXT,
    activo TINYINT DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA VEHICULOS
-- =====================================================

CREATE TABLE vehiculos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    placa VARCHAR(50) NOT NULL UNIQUE,
    marca VARCHAR(100) NOT NULL,
    modelo VARCHAR(100) NOT NULL,
    anio INT NOT NULL,
    capacidad_carga VARCHAR(100),
    estado ENUM('activo', 'mantenimiento', 'fuera_servicio') DEFAULT 'activo',
    activo TINYINT DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- =====================================================
-- TABLA CAMARAS
-- Cámara ligada al vehículo/camión
-- =====================================================

CREATE TABLE camaras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_vehiculo INT NOT NULL,
    nombre VARCHAR(100),
    url_stream VARCHAR(255),
    estado ENUM('activa', 'desconectada') DEFAULT 'activa',
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_vehiculo)
    REFERENCES vehiculos(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================================
-- TABLA VIAJES
-- =====================================================

CREATE TABLE viajes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_chofer INT NOT NULL,
    id_monitor INT NOT NULL,
    id_operador INT NOT NULL,
    id_ruta INT NOT NULL,
    id_vehiculo INT NOT NULL,

    carga VARCHAR(150) NOT NULL,
    peso_carga DECIMAL(10,2),
    fecha_salida DATETIME NOT NULL,
    fecha_llegada DATETIME NOT NULL,

    estado ENUM(
        'en_ruta',
        'finalizado',
        'cancelado',
        'emergencia',
        'retraso'
    ) DEFAULT 'en_ruta',

    observaciones TEXT,
    activo TINYINT DEFAULT 1,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_chofer)
    REFERENCES choferes(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    FOREIGN KEY (id_monitor)
    REFERENCES monitores(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    FOREIGN KEY (id_operador)
    REFERENCES operadores(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    FOREIGN KEY (id_ruta)
    REFERENCES rutas(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    FOREIGN KEY (id_vehiculo)
    REFERENCES vehiculos(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================================
-- TABLA MONITOREO
-- Datos enviados por Python
-- =====================================================

CREATE TABLE monitoreo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_viaje INT NOT NULL,

    fatiga INT DEFAULT 0,

    -- 0 = abiertos
    -- 1 = cerrados
    -- 2 = no visibles
    ojos_cerrados TINYINT DEFAULT 0,

    -- 0 = no detectado
    -- 1 = detectado
    cabeceo TINYINT DEFAULT 0,

    estado VARCHAR(50) DEFAULT 'NORMAL',

    latitud DECIMAL(10,7) NULL,
    longitud DECIMAL(10,7) NULL,
    velocidad DECIMAL(10,2) NULL,

    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_viaje)
    REFERENCES viajes(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================================
-- TABLA ALERTAS
-- Alertas generadas por la IA
-- =====================================================

CREATE TABLE alertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_viaje INT NOT NULL,

    tipo ENUM(
        'somnolencia',
        'distraccion',
        'fatiga',
        'velocidad',
        'emergencia'
    ) NOT NULL,

    nivel_fatiga INT DEFAULT 0,
    descripcion TEXT,

    -- 0 = en proceso
    -- 1 = atendida
    atendida TINYINT DEFAULT 0,

    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_viaje)
    REFERENCES viajes(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================================
-- TABLA MONITOR VIAJE ACTIVO
-- Registra cuando el monitor está dentro del detalle del viaje
-- =====================================================

CREATE TABLE monitor_viaje_activo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_viaje INT NOT NULL,
    id_usuario_monitor INT NOT NULL,
    ultima_conexion DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_viaje)
    REFERENCES viajes(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    FOREIGN KEY (id_usuario_monitor)
    REFERENCES usuarios(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

-- =====================================================
-- TABLA ACCESOS TEMPORALES
-- Para enlaces temporales de alerta, por si después se usan
-- =====================================================

CREATE TABLE accesos_temporales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_alerta INT NOT NULL,
    id_viaje INT NOT NULL,
    token VARCHAR(100) NOT NULL UNIQUE,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_expiracion DATETIME NOT NULL,
    usado TINYINT DEFAULT 0,

    FOREIGN KEY (id_alerta)
    REFERENCES alertas(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    FOREIGN KEY (id_viaje)
    REFERENCES viajes(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

-- =====================================================
-- TABLA SEÑALES DE VOZ
-- Esta tabla era para WebRTC con navegador-navegador.
-- Si usamos voz directa con Python, puede quedar sin usarse.
-- =====================================================

CREATE TABLE senales_voz (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_viaje INT NOT NULL,
    emisor ENUM('monitor', 'chofer') NOT NULL,
    receptor ENUM('monitor', 'chofer') NOT NULL,
    tipo ENUM('offer', 'answer', 'candidate') NOT NULL,
    contenido LONGTEXT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_viaje)
    REFERENCES viajes(id)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

-- =====================================================
-- TABLA AUDITORIA
-- Registro de inicios de sesión, cierres y cambios
-- =====================================================

CREATE TABLE auditoria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NULL,
    accion VARCHAR(100) NOT NULL,
    tabla_afectada VARCHAR(100),
    registro_id INT,
    descripcion TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_usuario)
    REFERENCES usuarios(id)
    ON UPDATE CASCADE
    ON DELETE SET NULL
);

-- =====================================================
-- DATOS DE PRUEBA OPCIONALES
-- Contraseña para todos: admin123
-- =====================================================

INSERT INTO usuarios (
    nombre,
    usuario,
    password,
    rol,
    telefono,
    correo,
    telegram_chat_id,
    activo
)
VALUES
(
    'Operador Demo',
    'operador',
    '$2y$12$SG9x2S3eMfL4e2pL2XCHPO1q9vfKac2jDxOg7J3fTcObSNALtWDSK',
    'operador',
    '6690000001',
    'operador@sistema.com',
    NULL,
    1
),
(
    'Monitor Demo',
    'monitor',
    '$2y$12$SG9x2S3eMfL4e2pL2XCHPO1q9vfKac2jDxOg7J3fTcObSNALtWDSK',
    'monitor',
    '6690000002',
    'monitor@sistema.com',
    NULL,
    1
),
(
    'Chofer Demo',
    'chofer',
    '$2y$12$SG9x2S3eMfL4e2pL2XCHPO1q9vfKac2jDxOg7J3fTcObSNALtWDSK',
    'chofer',
    '6690000003',
    'chofer@sistema.com',
    NULL,
    1
);

-- Crear perfiles correspondientes

INSERT INTO operadores (id_usuario)
SELECT id FROM usuarios
WHERE rol = 'operador';

INSERT INTO monitores (id_usuario)
SELECT id FROM usuarios
WHERE rol = 'monitor';

INSERT INTO choferes (id_usuario, licencia, experiencia_anios)
SELECT id, 'LIC-DEMO-001', 3 FROM usuarios
WHERE rol = 'chofer';

-- Ruta de prueba

INSERT INTO rutas (
    origen,
    destino,
    distancia_km,
    tiempo_estimado,
    descripcion,
    activo
)
VALUES (
    'Mazatlán, Sinaloa',
    'Culiacán, Sinaloa',
    220.00,
    '3 horas',
    'Ruta de prueba para monitoreo de tráiler.',
    1
);

-- Vehículo de prueba

INSERT INTO vehiculos (
    placa,
    marca,
    modelo,
    anio,
    capacidad_carga,
    estado,
    activo
)
VALUES (
    'ABC-123',
    'Kenworth',
    'T680',
    2022,
    '30 toneladas',
    'activo',
    1
);

-- Cámara de prueba
-- Cambia la IP por la IP real de la computadora donde corre Python

INSERT INTO camaras (
    id_vehiculo,
    nombre,
    url_stream,
    estado
)
VALUES (
    1,
    'Cámara cabina',
    'http://192.168.11.2:5000/video_feed',
    'activa'
);

-- Viaje de prueba
-- Queda automáticamente en_ruta

INSERT INTO viajes (
    id_chofer,
    id_monitor,
    id_operador,
    id_ruta,
    id_vehiculo,
    carga,
    peso_carga,
    fecha_salida,
    fecha_llegada,
    estado,
    observaciones,
    activo
)
VALUES (
    1,
    1,
    1,
    1,
    1,
    'Carga de prueba',
    12000.00,
    NOW(),
    DATE_ADD(NOW(), INTERVAL 3 HOUR),
    'en_ruta',
    'Viaje de prueba del sistema.',
    1
);