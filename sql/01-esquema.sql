CREATE DATABASE IF NOT EXISTS caso07_escrutinio_judith CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE caso07_escrutinio_judith;
CREATE TABLE IF NOT EXISTS sedes (
    id INT PRIMARY KEY, nombre VARCHAR(30) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS cuentas (
    id INT PRIMARY KEY, usuario VARCHAR(40) NOT NULL UNIQUE, clave_hash VARCHAR(255) NOT NULL,
    rol ENUM('operador','supervisor','auditoria') NOT NULL, sede_id INT NOT NULL,
    UNIQUE(id,sede_id),
    FOREIGN KEY(sede_id) REFERENCES sedes(id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS opciones (
    codigo VARCHAR(8) PRIMARY KEY, tipo ENUM('Lista','Blanco','Nulo') NOT NULL
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS expedientes (
    id INT PRIMARY KEY, codigo VARCHAR(20) NOT NULL UNIQUE, origen VARCHAR(120) NOT NULL,
    sede_id INT NOT NULL, autor_id INT NOT NULL, version INT NOT NULL DEFAULT 0,
    estado ENUM('Borrador','Revision','Devuelto','Confirmado') NOT NULL DEFAULT 'Borrador',
    FOREIGN KEY(autor_id,sede_id) REFERENCES cuentas(id,sede_id),
    CHECK (version>=0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS versiones (
    expediente_id INT NOT NULL, numero INT NOT NULL, votantes INT NOT NULL,
    enviada_por INT NOT NULL, enviada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(expediente_id,numero),
    FOREIGN KEY(expediente_id) REFERENCES expedientes(id),
    FOREIGN KEY(enviada_por) REFERENCES cuentas(id),
    CHECK (numero>0 AND votantes>0)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS votos_version (
    expediente_id INT NOT NULL, numero INT NOT NULL, codigo VARCHAR(8) NOT NULL,
    votos INT NOT NULL CHECK (votos>=0),
    PRIMARY KEY(expediente_id,numero,codigo),
    FOREIGN KEY(expediente_id,numero) REFERENCES versiones(expediente_id,numero),
    FOREIGN KEY(codigo) REFERENCES opciones(codigo)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS confirmaciones (
    expediente_id INT PRIMARY KEY, version_origen INT NOT NULL, version_final INT NOT NULL,
    cuenta_id INT NOT NULL, clave CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
    huella CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    votantes INT NOT NULL, base_valida INT NOT NULL, blancos INT NOT NULL, nulos INT NOT NULL,
    rama ENUM('Directo','Segunda vuelta') NOT NULL,
    confirmada_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY(expediente_id,version_origen) REFERENCES versiones(expediente_id,numero),
    FOREIGN KEY(cuenta_id) REFERENCES cuentas(id),
    CHECK (version_final=version_origen+1),
    CHECK (base_valida>0 AND blancos>=0 AND nulos>=0 AND votantes=base_valida+blancos+nulos)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS votos_confirmados (
    expediente_id INT NOT NULL, codigo VARCHAR(8) NOT NULL, votos INT NOT NULL CHECK (votos>=0),
    clasifica TINYINT NOT NULL CHECK (clasifica IN (0,1)),
    PRIMARY KEY(expediente_id,codigo),
    FOREIGN KEY(expediente_id) REFERENCES confirmaciones(expediente_id),
    FOREIGN KEY(codigo) REFERENCES opciones(codigo)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS historial (
    id BIGINT AUTO_INCREMENT PRIMARY KEY, expediente_id INT NOT NULL, version INT NOT NULL,
    cuenta_id INT NOT NULL, accion ENUM('Enviar','Devolver','Confirmar') NOT NULL,
    motivo VARCHAR(200) NULL, ocurrido_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE(expediente_id,version,accion),
    FOREIGN KEY(expediente_id) REFERENCES expedientes(id),
    FOREIGN KEY(cuenta_id) REFERENCES cuentas(id)
) ENGINE=InnoDB;
