-- Crear base de datos y usarla
CREATE DATABASE IF NOT EXISTS BIGRADO;
USE BIGRADO;

-- Tabla de roles
CREATE TABLE Rol (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,               -- ID del rol
    Nombre_Rol VARCHAR(250) NOT NULL UNIQUE,                  -- Nombre del rol
    Descripcion VARCHAR(250),                                 -- Descripción
    Estado_Rol ENUM('A', 'I') DEFAULT 'A',					-- Estado (Activo/Inactivo)
    INDEX idx_estado_rol (Estado_Rol)
);


-- Tabla de usuarios
CREATE TABLE Usuario (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,                        -- ID del usuario
    Tipo_Identificacion VARCHAR(50) NOT NULL,                 -- Tipo de documento
    Numero_Identificacion VARCHAR(20) NOT NULL UNIQUE,        -- Documento
    Nombres VARCHAR(100) NOT NULL,
    Apellidos VARCHAR(100) NOT NULL,
    Fecha_Nacimiento DATE NOT NULL,
    Lugar_Nacimiento VARCHAR(100) NOT NULL,
    Genero ENUM('Masculino', 'Femenino', 'Otro') NOT NULL,
    Nacionalidad VARCHAR(100) NOT NULL,
    Direccion VARCHAR(250) NOT NULL,
    Ciudad VARCHAR(100) NOT NULL,
    Departamento VARCHAR(100) NOT NULL,
    Telefono VARCHAR(20) NOT NULL,
    Correo_Electronico VARCHAR(100) NOT NULL UNIQUE,
    Clave VARCHAR(255) NOT NULL,
    Estado_usuario ENUM('A', 'I') DEFAULT 'A',
    Foto_Perfil VARCHAR(250),
    Rol_usuario INT UNSIGNED,
    -- Índices para mejorar búsqueda y rendimiento
    INDEX idx_estado_usuario (Estado_usuario),
    INDEX idx_genero_usuario (Genero),
    INDEX idx_dep_ciudad (Departamento, Ciudad),
    INDEX idx_rol_usuario (Rol_usuario),

    -- Clave foránea
    CONSTRAINT FK_Rol_usua FOREIGN KEY (Rol_usuario) REFERENCES Rol(id)
);

-- Tabla Universidad_Convenio
CREATE TABLE Universidad_Convenio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Universidad INT,
    Fecha_Inicio DATE,
    Fecha_Fin DATE,
    Nombre_Convenio VARCHAR(150),
    Nombre_Coordinador_Origen VARCHAR(100),
    Nombre_Coordinador_Destino VARCHAR(100),
    Tipo_Convenio VARCHAR(50),
    Estado_Convenio VARCHAR(50),
    Pais VARCHAR(100),
    id_Documentos BLOB,
    Nombre_Contacto_Universidad_Destino VARCHAR(100),
    Telefono_Universidad_Convenio VARCHAR(20),
    Correo_Universidad_Convenio VARCHAR(100),
     -- Índices para mejorar búsqueda y rendimiento
	INDEX idx_id_universidad (id_Universidad),
	INDEX idx_tipo_convenio (Tipo_Convenio),
	INDEX idx_estado_convenio (Estado_Convenio),
	INDEX idx_pais_uc (Pais)

);

-- Tabla Programa_Curricular
CREATE TABLE Programa_Curricular (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Universidad INT,
    Nombre_Programa_Curricular VARCHAR(150),
    Nombre_Coordinador_Curricular VARCHAR(100),
    Telefono_Coordinador_Curricular VARCHAR(20),
    Correo_Coordinador_Curricular VARCHAR(100),
     -- Índices para mejorar búsqueda y rendimiento
    INDEX idx_id_universidad_pc (id_Universidad)

);

-- Tabla Convocatoria_Intercambio
CREATE TABLE Convocatoria_Intercambio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Convenio INT,
    id_Programa_Curricular INT,
    Pais VARCHAR(100),
    Descripcion_Oferta VARCHAR(200),
    Fecha_Inicio DATE,
    Fecha_Fin DATE,
    Financiacion VARCHAR(150),
    Duracion_Movilidad VARCHAR(100),
    Requisitos VARCHAR(200),
    Documentos_Convocatoria VARCHAR(200),
    Proceso_Seleccion VARCHAR(200),
    Cronograma VARCHAR(200),
    Aclaracion_Reclamacion VARCHAR(200),
    Fecha_Inicio_Programa DATE,
    Mayor_Informacion VARCHAR(200),
    Requisitos_Academicos VARCHAR(200),
    Carta_Aceptacion_Terminos BLOB,
     -- Índices para mejorar búsqueda y rendimiento
    INDEX idx_id_convenio (id_Convenio),
	INDEX idx_id_programa (id_Programa_Curricular),
	INDEX idx_pais_ci (Pais)

);

-- Tabla Inscripcion
CREATE TABLE Inscripcion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Usuario INT,
    Nombre_Persona_Emergencia VARCHAR(100),
    Parentesco VARCHAR(50),
    Telefono VARCHAR(20),
    Correo VARCHAR(100),
    Sede VARCHAR(100),
    Facultad VARCHAR(100),
    Nivel_Formacion VARCHAR(50),
    id_Programa_Curricular INT,
    Promedio_Academico DOUBLE,
    id_Universidad_Convenio INT,
    id_Convocatoria_Intercambio INT,
    Ciudad VARCHAR(100),
    Facultad_Universidad_Convenio VARCHAR(100),
    Programa_Universidad_Convenio VARCHAR(100),
    Modalidad VARCHAR(50),
    Prorroga VARCHAR(50),
    Fecha_Inicio DATE,
    Fecha_Fin DATE,
    Duracion_Meses INT,
    Documentos_Doble_Titulacion BLOB,
    
     -- Índices para mejorar búsqueda y rendimiento
    INDEX idx_id_usuario (id_Usuario),
	INDEX idx_id_programa (id_Programa_Curricular),
	INDEX idx_id_universidad_convenio (id_Universidad_Convenio),
	INDEX idx_id_convocatoria (id_Convocatoria_Intercambio),
	INDEX idx_ciudad (Ciudad),
	INDEX idx_modalidad (Modalidad),
    
    -- Claves foráneas  
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),
    FOREIGN KEY (id_Programa_Curricular) REFERENCES Programa_Curricular(id),
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id),
    FOREIGN KEY (id_Convocatoria_Intercambio) REFERENCES Convocatoria_Intercambio(id)
);

-- Tabla Aval_Consejo
CREATE TABLE Aval_Consejo (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Inscripcion INT,
    id_Usuario INT,
    Semestre_Fecha_Inicio DATE,
    Semestre_Fecha_Fin DATE,
    id_Universidad_Convenio INT,
    Fecha_Aval_Consejo DATE,
    Numero_Acta_Consejo INT,
    Nombre_Secretaria_Facultad VARCHAR(100),
    Aval_Consejo BLOB,
    
     -- Índices para mejorar búsqueda y rendimiento
     INDEX idx_id_inscripcion_ac (id_Inscripcion),
	INDEX idx_id_usuario_ac (id_Usuario),
	INDEX idx_id_universidad_ac (id_Universidad_Convenio),

     -- Claves foráneas
    FOREIGN KEY (id_Inscripcion) REFERENCES Inscripcion(id),
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),
    FOREIGN KEY (id_Universidad_Convenio) REFERENCES Universidad_Convenio(id)
);

-- Tabla Seguimiento_Intercambio
CREATE TABLE Seguimiento_Intercambio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_Usuario INT,
    id_Inscripcion INT,
    Carta_Presentacion BLOB,
    Carta_Aceptacion BLOB,
    Peama_Paes BOOLEAN,
    Apoyo_Externo BOOLEAN,
    Monto_Pesos INT,
    Recibo_Pago BLOB,
    Copia_Seguro_Medico BLOB,
    Copia_Formato_Llegada BLOB,
    -- Índices para mejorar búsqueda y rendimiento
    INDEX idx_id_usuario_si (id_Usuario),
	INDEX idx_id_inscripcion_si (id_Inscripcion),

    -- Clave foránea
    FOREIGN KEY (id_Usuario) REFERENCES Usuario(id),
    FOREIGN KEY (id_Inscripcion) REFERENCES Inscripcion(id)
);

SELECT * FROM Rol; 
SELECT * FROM Usuario; 
SELECT * FROM Universidad_Convenio; 
SELECT * FROM Programa_Curricular; 
SELECT * FROM Convocatoria_Intercambio; 
SELECT * FROM Inscripcion; 
SELECT * FROM Aval_Consejo; 
SELECT * FROM Seguimiento_Intercambio; 






