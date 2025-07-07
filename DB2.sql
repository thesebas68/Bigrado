-- Crear base de datos y usarla
CREATE DATABASE BIGRADO;                             -- Crea la base de datos BIGRADO si no existe
USE BIGRADO;                                                      -- Selecciona la base de datos BIGRADO para trabajar en ella

-- Tabla de roles
CREATE TABLE Rol (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,                   -- ID del rol, autoincremental y clave primaria
    Nombre_Rol VARCHAR(250) NOT NULL UNIQUE,                      -- Nombre del rol, obligatorio y único
    Descripcion VARCHAR(250),                                     -- Descripción del rol, opcional
    Estado_Rol ENUM('A', 'I') DEFAULT 'A',                        -- Estado del rol: A (Activo), I (Inactivo), por defecto Activo
    INDEX idx_estado_rol (Estado_Rol)                            -- Índice para búsquedas por estado del rol
);

CREATE TABLE Clave_Reset ( -- Crea una nueva tabla llamada 'Password_Reset' para gestionar la recuperación de contraseñas
    id INT AUTO_INCREMENT PRIMARY KEY,-- Campo 'id' como clave primaria con incremento automático (identificador único de cada solicitud)
    email VARCHAR(255) NOT NULL,-- Campo 'email' para almacenar el correo del usuario que solicita el restablecimiento (obligatorio)
    token VARCHAR(255) NOT NULL,-- Campo 'token' para guardar un valor único generado que valida el restablecimiento (obligatorio)
    expires_at DATETIME NOT NULL,  -- Campo 'expires_at' para guardar la fecha y hora de vencimiento del token (obligatorio)
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (email),                          -- Crea un índice sobre el campo 'email' para búsquedas más rápidas por correo
    INDEX (token)                           -- Crea un índice sobre el campo 'token' para validaciones rápidas durante el restablecimiento
);

-- Tabla de usuarios
CREATE TABLE Usuario (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,                   -- ID del usuario, autoincremental y clave primaria
    Tipo_Identificacion VARCHAR(50) ,                     -- Tipo de documento (CC, TI, etc.)
    Numero_Identificacion VARCHAR(20) UNIQUE,            -- Número de documento, único
    Nombres VARCHAR(100),                                -- Nombres del usuario
    Apellidos VARCHAR(100),                              -- Apellidos del usuario
    Fecha_Nacimiento DATE,                               -- Fecha de nacimiento
    Lugar_Nacimiento VARCHAR(100) ,                       -- Lugar de nacimiento
    Nacionalidad VARCHAR(100),                           -- Nacionalidad del usuario
    Direccion VARCHAR(250),                              -- Dirección del usuario
    Ciudad VARCHAR(100),                                 -- Ciudad de residencia
    Departamento VARCHAR(100),                           -- Departamento de residencia
    Telefono VARCHAR(20),                                -- Teléfono de contacto
    Correo_Electronico VARCHAR(100) UNIQUE,              -- Correo electrónico, único
    Genero ENUM('Masculino', 'Femenino', 'Otro') ,        -- Género del usuario
    Clave VARCHAR(255),                                  -- Contraseña del usuario (encriptada preferiblemente)
    Estado_usuario ENUM('A', 'I') DEFAULT 'A',                    -- Estado del usuario: A (Activo), I (Inactivo)
    Foto_Perfil VARCHAR(250),                                     -- Ruta o nombre del archivo de la foto de perfil
    Rol_usuario INT UNSIGNED,                                     -- Relación con el rol asignado al usuario
    INDEX idx_estado_usuario (Estado_usuario),                    -- Índice para búsquedas por estado
    INDEX idx_genero_usuario (Genero),                            -- Índice para búsquedas por género
    INDEX idx_dep_ciudad (Departamento, Ciudad),                  -- Índice combinado para búsquedas por ubicación
    INDEX idx_rol_usuario (Rol_usuario),                          -- Índice para búsquedas por rol
    CONSTRAINT FK_Rol_usua FOREIGN KEY (Rol_usuario) REFERENCES Rol(id) -- Clave foránea que relaciona con la tabla Rol
);

-- Tabla Universidad_Convenio
CREATE TABLE Universidad_Convenio (
    id_convenio INT AUTO_INCREMENT PRIMARY KEY,                            -- ID del convenio universidad, autoincremental
    Nombre_Universidad VARCHAR(250), 
    Fecha_Inicio DATE,                                            -- Fecha de inicio del convenio
    Fecha_Fin DATE,                                               -- Fecha de finalización del convenio
    Nombre_Convenio VARCHAR(150),                                 -- Nombre del convenio
    Nombre_Coordinador_Origen VARCHAR(100),                       -- Coordinador desde la universidad de origen
    Nombre_Coordinador_Destino VARCHAR(100),                      -- Coordinador desde la universidad destino
    Tipo_Convenio VARCHAR(50),                                    -- Tipo de convenio (marco, específico, etc.)
    Estado_Convenio VARCHAR(50),                                  -- Estado del convenio (activo, vencido, etc.)
    Pais VARCHAR(100),                                            -- País de la universidad destino
    ciudad VARCHAR (250),
    id_Documentos BLOB,                                           -- Documentos del convenio (PDFs, etc.)
    Nombre_Contacto_Universidad_Destino VARCHAR(100),             -- Persona de contacto en la universidad destino
    Telefono_Universidad_Convenio VARCHAR(20),                    -- Teléfono de contacto
    Correo_Universidad_Convenio VARCHAR(100),                     -- Correo electrónico del contacto
    INDEX idx_id_convenio (id_convenio),                    -- Índice por universidad
    INDEX idx_tipo_convenio (Tipo_Convenio),                      -- Índice por tipo de convenio
    INDEX idx_estado_convenio (Estado_Convenio),                  -- Índice por estado del convenio
    INDEX idx_pais_uc (Pais)                                      -- Índice por país
);

-- Tabla Programa_Curricular
CREATE TABLE Programa_Curricular (
    id_Programa_Curricular INT AUTO_INCREMENT PRIMARY KEY,                            -- ID del programa curricular
    Nombre_Programa_Curricular VARCHAR(150),                      -- Nombre del programa
    Sede_Programa_Curricular VARCHAR(150),
    Facultad_Programa_Curricular VARCHAR(150),
    Nivel_Formacion VARCHAR (250),
    Nombre_Coordinador_Curricular VARCHAR(100),                   -- Coordinador del programa
    Telefono_Coordinador_Curricular VARCHAR(20),                  -- Teléfono del coordinador
    Correo_Coordinador_Curricular VARCHAR(100),                   -- Correo del coordinador
    INDEX idx_id_programa_pc (id_Programa_Curricular)                  -- Índice por programa curricular
);

-- Tabla Convocatoria_Intercambio
CREATE TABLE Convocatoria_Intercambio (
    id_Convocatoria INT AUTO_INCREMENT PRIMARY KEY,                            -- ID de la convocatoria
    Nombre_convocatoria VARCHAR(250),
    id_Universidad_Convenio INT,                                              -- Convenio asociado
    Pais VARCHAR(100),                                            -- País de destino
    Descripcion_Oferta VARCHAR(200),                              -- Descripción de la oferta
    Fecha_Inicio DATE,                                            -- Fecha de inicio de la convocatoria
    Fecha_Fin DATE,                                               -- Fecha de fin de la convocatoria
    id_Programa_Curricular INT,                                   -- Programa curricular relacionado
    Nombre_Programa_Curricular VARCHAR (250),
    Financiacion VARCHAR(150),                                    -- Fuente de financiación
    Duracion_Movilidad VARCHAR(100),                              -- Duración del intercambio
    Requisitos VARCHAR(200),                                      -- Requisitos generales
    Documentos_Convocatoria VARCHAR(200),                         -- Documentos requeridos
    Proceso_Seleccion VARCHAR(200),                               -- Detalles del proceso de selección
    Cronograma VARCHAR(200),                                      -- Cronograma del proceso
    Aclaracion_Reclamacion VARCHAR(200),                          -- Información sobre reclamaciones
    Fecha_Inicio_Programa DATE,                                   -- Fecha de inicio del programa académico
    Mayor_Informacion VARCHAR(200),                               -- Fuente para obtener más información
    Requisitos_Academicos VARCHAR(200),                           -- Requisitos académicos
    Carta_Aceptacion_Terminos BLOB,                               -- Archivo con aceptación de términos
    INDEX idx_id_Universidad_Convenio (id_Universidad_Convenio),  -- Índice por convenio
    INDEX idx_id_programa (id_Programa_Curricular),               -- Índice por programa
    INDEX idx_pais_ci (Pais)                                      -- Índice por país
    /*
    FOREIGN KEY (id_Programa_Curricular) REFERENCES Programa_Curricular(id), -- Clave foránea con Programa
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id), -- Clave foránea con Universidad
    */
);



-- Tabla Inscripcion
CREATE TABLE Inscripcion (
    id INT AUTO_INCREMENT PRIMARY KEY,                            -- ID de la inscripción
    id_Usuario INT,                                               -- ID del usuario que se inscribe
    Nombre_Persona_Emergencia VARCHAR(100),                       -- Contacto de emergencia
    Parentesco VARCHAR(50),                                       -- Parentesco del contacto
    Telefono VARCHAR(20),                                         -- Teléfono del contacto
    Celular VARCHAR(20),
    Correo VARCHAR(100),                                          -- Correo del contacto
    id_Programa_Curricular INT,                                   -- Programa académico actual
    Nombre_Programa_curricular VARCHAR (250),
    Promedio_Academico DOUBLE,                                    -- Promedio académico del estudiante
    id_Universidad_Convenio INT,                                  -- Universidad destino
    id_Convocatoria_Intercambio INT,                              -- Convocatoria a la que aplica
    Ciudad VARCHAR(100),                                          -- Ciudad destino
    Facultad_Universidad_Convenio VARCHAR(100),                   -- Facultad en universidad destino
    Programa_Universidad_Convenio VARCHAR(100),                   -- Programa en universidad destino
    Modalidad VARCHAR(50),                                        -- Modalidad de intercambio (virtual/presencial)
    Prorroga VARCHAR(50),                                         -- Prórroga solicitada (si aplica)
    Fecha_Inicio DATE,                                            -- Fecha de inicio del intercambio
    Fecha_Fin DATE,                                               -- Fecha de finalización del intercambio
    Duracion_Meses INT,                                           -- Duración en meses
    Documentos_Doble_Titulacion BLOB,                             -- Documentación para doble titulación
    INDEX idx_id_usuario (id_Usuario),                            -- Índice por usuario
    INDEX idx_id_programa (id_Programa_Curricular),               -- Índice por programa curricular
    INDEX idx_id_convenio (id_Universidad_Convenio), -- Índice por universidad destino
    INDEX idx_id_convocatoria (id_Convocatoria_Intercambio),     -- Índice por convocatoria
    INDEX idx_ciudad (Ciudad),                                    -- Índice por ciudad
    INDEX idx_modalidad (Modalidad)                              -- Índice por modalidad
    /*
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),              -- Clave foránea con Usuario
    FOREIGN KEY (id_Programa_Curricular) REFERENCES Programa_Curricular(id), -- Clave foránea con Programa
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id), -- Clave foránea con Universidad
    FOREIGN KEY (id_Convocatoria_Intercambio) REFERENCES Convocatoria_Intercambio(id) -- Clave foránea con Convocatoria
    */
);

-- Tabla Aval_Consejo
CREATE TABLE Aval_Consejo (
    id INT AUTO_INCREMENT PRIMARY KEY,                            -- ID del aval
    id_Inscripcion INT,                                           -- Inscripción relacionada
    id_Usuario INT,                                               -- Usuario que recibe el aval
    Semestre_Fecha_Inicio DATE,                                   -- Fecha inicio del semestre
    Semestre_Fecha_Fin DATE,                                      -- Fecha fin del semestre
    id_Universidad_Convenio INT,                                  -- Universidad destino
    Fecha_Aval_Consejo DATE,                                      -- Fecha del aval del consejo
    Numero_Acta_Consejo INT,                                      -- Número de acta del consejo
    Nombre_Secretaria_Facultad VARCHAR(100),                      -- Secretaria académica
    Aval_Consejo BLOB                                         -- Documento del aval
    /*INDEX idx_id_inscripcion_ac (id_Inscripcion),                -- Índice por inscripción
    INDEX idx_id_usuario_ac (id_Usuario),                         -- Índice por usuario
    INDEX idx_id_universidad_ac (id_Universidad_Convenio),       -- Índice por universidad
    FOREIGN KEY (id_Inscripcion) REFERENCES Inscripcion(id),     -- Clave foránea con Inscripción
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),              -- Clave foránea con Usuario
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id) -- Clave foránea con Universidad
    */
);

-- Tabla Seguimiento_Intercambio
CREATE TABLE Seguimiento_Intercambio (
    id_Seguimiento INT AUTO_INCREMENT PRIMARY KEY,                            -- ID del seguimiento
    id_Usuario INT,                                               -- Usuario que realiza el intercambio
    id_Inscripcion INT,                                           -- Inscripción correspondiente
    Carta_Presentacion BLOB,                                      -- Documento de carta de presentación
    Carta_Aceptacion BLOB,                                        -- Documento de carta de aceptación
    Peama_Paes BOOLEAN,                                           -- Indica si es PEAMA/PAES
    Apoyo_Externo BOOLEAN,                                        -- Si recibe apoyo externo
    Monto_Pesos INT,                                              -- Monto recibido en pesos
    Recibo_Pago BLOB,                                             -- Recibo de pago
    Copia_Seguro_Medico BLOB,                                     -- Copia del seguro médico
    Copia_Formato_Llegada BLOB,									  -- Formato de llegada
    Semestre varchar (250),
    semestre_inicio VARCHAR(250),
    semestre_fin VARCHAR (250),
    id_convenio_universidad INT,
    fecha_consejo varchar (250),
    numero_acta varchar (250),
    Nombre_Secretaria varchar (250),
    documentos_soporte blob
    /*
    INDEX idx_id_usuario_si (id_Usuario),                         -- Índice por usuario
    INDEX idx_id_inscripcion_si (id_Inscripcion),                 -- Índice por inscripción
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),              -- Clave foránea con Usuario
    FOREIGN KEY (id_Inscripcion) REFERENCES Inscripcion(id)       -- Clave foránea con Inscripción
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id) -- Clave foránea con Universidad
    */
);

-- Consultas para visualizar los datos en las tablas
SELECT * FROM Rol;                                                -- Muestra todos los roles
SELECT 
    *
FROM
    Usuario;                                            -- Muestra todos los usuarios
SELECT * FROM Universidad_Convenio;                               -- Muestra todos los convenios universidad
SELECT * FROM Programa_Curricular;                                -- Muestra todos los programas curriculares
SELECT * FROM Convocatoria_Intercambio;                           -- Muestra todas las convocatorias
SELECT * FROM Inscripcion;                                        -- Muestra todas las inscripciones
SELECT * FROM Aval_Consejo;                                       -- Muestra todos los avales del consejo
SELECT * FROM Seguimiento_Intercambio;                            -- Muestra todos los seguimientos

-- Insert para las tabals indicadas
-- Tabla rol 
INSERT INTO Rol (Nombre_Rol, Descripcion, Estado_Rol) VALUES
('Administrador', 'Acceso total al sistema', 'A'),
('Coordinador', 'Encargado de gestionar programas y convocatorias', 'A'),
('Profesional de apoyo', 'Apoya procesos administrativos y técnicos', 'A'),
('Estudiante', 'Usuario participante en intercambios académicos', 'A');

-- Tabla Usuarios 
INSERT INTO Usuario (
    Tipo_Identificacion, Numero_Identificacion, Nombres, Apellidos,
    Fecha_Nacimiento, Lugar_Nacimiento, Genero, Nacionalidad, Direccion,
    Ciudad, Departamento, Telefono, Correo_Electronico, Clave, Estado_usuario,
    Foto_Perfil, Rol_usuario
)
VALUES
('CC', '1000000001', 'Carlos', 'Pérez', '1990-01-15', 'Bogotá', 'Masculino', 'Colombiana', 'Cra 1 # 23-45', 'Bogotá', 'Cundinamarca', '3001112233', 'carlos.perez@correo.com', 'clave123', 'A', NULL, 1), -- Administrador
('CC', '1000000002', 'Ana', 'Gómez', '1985-05-10', 'Medellín', 'Femenino', 'Colombiana', 'Calle 50 # 12-30', 'Medellín', 'Antioquia', '3002223344', 'ana.gomez@correo.com', 'clave456', 'A', NULL, 2),    -- Coordinador
('CC', '1000000003', 'Luis', 'Martínez', '1992-08-25', 'Cali', 'Masculino', 'Colombiana', 'Av 4N # 34-21', 'Cali', 'Valle', '3003334455', 'luis.martinez@correo.com', 'clave789', 'A', NULL, 3),        -- Profesional de apoyo
('CC', '1000000004', 'María', 'Torres', '2000-03-22', 'Barranquilla', 'Femenino', 'Colombiana', 'Cl 72 # 10-50', 'Barranquilla', 'Atlántico', '3004445566', 'maria.torres@correo.com', 'clave101', 'A', NULL, 4); -- Estudiante