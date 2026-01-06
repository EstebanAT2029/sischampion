/* =========================================================
   SISTEMA CAMPEONATO DE FÚTBOL
   PHP + MySQL + Roles + Permisos por Módulo
========================================================= */

SET FOREIGN_KEY_CHECKS = 0;

/* =========================================================
   1. ROLES
========================================================= */
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion VARCHAR(150),
    estado TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

/* =========================================================
   2. USUARIOS
========================================================= */
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombres VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    id_rol INT NOT NULL,
    estado TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id)
);

/* =========================================================
   3. MÓDULOS (MENÚ / OPCIONES)
========================================================= */
CREATE TABLE modulos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icono VARCHAR(50),
    orden INT DEFAULT 0,
    estado TINYINT DEFAULT 1
);

/* =========================================================
   4. PERMISOS POR ROL Y MÓDULO
========================================================= */
CREATE TABLE rol_modulo_permisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    id_modulo INT NOT NULL,
    puede_ver TINYINT DEFAULT 0,
    puede_crear TINYINT DEFAULT 0,
    puede_editar TINYINT DEFAULT 0,
    puede_eliminar TINYINT DEFAULT 0,
    puede_registrar TINYINT DEFAULT 0,
    FOREIGN KEY (id_rol) REFERENCES roles(id),
    FOREIGN KEY (id_modulo) REFERENCES modulos(id),
    UNIQUE (id_rol, id_modulo)
);

/* =========================================================
   5. CAMPEONATOS
========================================================= */
CREATE TABLE campeonatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    temporada VARCHAR(20),
    fecha_inicio DATE,
    fecha_fin DATE,
    estado VARCHAR(20) DEFAULT 'ACTIVO'
);

/* =========================================================
   6. EQUIPOS
========================================================= */
CREATE TABLE equipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_campeonato INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    escudo VARCHAR(255),
    ciudad VARCHAR(100),
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_campeonato) REFERENCES campeonatos(id)
);

/* =========================================================
   7. JUGADORES
========================================================= */
CREATE TABLE jugadores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_equipo INT NOT NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    dorsal INT,
    posicion VARCHAR(50),
    estado TINYINT DEFAULT 1,
    FOREIGN KEY (id_equipo) REFERENCES equipos(id)
);

/* =========================================================
   8. JORNADAS
========================================================= */
CREATE TABLE jornadas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_campeonato INT NOT NULL,
    numero INT NOT NULL,
    fecha_inicio DATE,
    fecha_fin DATE,
    FOREIGN KEY (id_campeonato) REFERENCES campeonatos(id)
);

/* =========================================================
   9. PARTIDOS
========================================================= */
CREATE TABLE partidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_campeonato INT NOT NULL,
    id_jornada INT NOT NULL,
    equipo_local INT NOT NULL,
    equipo_visita INT NOT NULL,
    fecha DATE,
    hora TIME,
    estado VARCHAR(20) DEFAULT 'PROGRAMADO',
    goles_local INT DEFAULT 0,
    goles_visita INT DEFAULT 0,
    pos_local INT DEFAULT 0,
    pos_visita INT DEFAULT 0,
    arbitro_id INT,
    FOREIGN KEY (id_campeonato) REFERENCES campeonatos(id),
    FOREIGN KEY (id_jornada) REFERENCES jornadas(id),
    FOREIGN KEY (equipo_local) REFERENCES equipos(id),
    FOREIGN KEY (equipo_visita) REFERENCES equipos(id),
    FOREIGN KEY (arbitro_id) REFERENCES usuarios(id)
);

/* =========================================================
   10. GOLES
========================================================= */
CREATE TABLE goles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_partido INT NOT NULL,
    id_equipo INT NOT NULL,
    id_jugador INT NOT NULL,
    minuto INT NOT NULL,
    tipo ENUM('JUGADA','PENAL','AUTOGOL') DEFAULT 'JUGADA',
    FOREIGN KEY (id_partido) REFERENCES partidos(id),
    FOREIGN KEY (id_equipo) REFERENCES equipos(id),
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id)
);

/* =========================================================
   11. TARJETAS
========================================================= */
CREATE TABLE tarjetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_partido INT NOT NULL,
    id_equipo INT NOT NULL,
    id_jugador INT NOT NULL,
    minuto INT NOT NULL,
    tipo ENUM('AMARILLA','ROJA') NOT NULL,
    FOREIGN KEY (id_partido) REFERENCES partidos(id),
    FOREIGN KEY (id_equipo) REFERENCES equipos(id),
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id)
);

/* =========================================================
   12. SANCIONES
========================================================= */
CREATE TABLE sanciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_jugador INT NOT NULL,
    motivo VARCHAR(100),
    jornadas INT DEFAULT 1,
    estado VARCHAR(20) DEFAULT 'ACTIVA',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_jugador) REFERENCES jugadores(id)
);

/* =========================================================
   13. DATOS INICIALES
========================================================= */

/* Roles */
INSERT INTO roles (nombre, descripcion) VALUES
('ADMIN','Administrador del sistema'),
('ORGANIZADOR','Gestión del campeonato'),
('ARBITRO','Registro de partidos'),
('CONSULTA','Solo lectura');

/* Módulos */
INSERT INTO modulos (nombre, slug, icono, orden) VALUES
('Dashboard','dashboard','home',1),
('Campeonatos','campeonatos','trophy',2),
('Equipos','equipos','users',3),
('Jugadores','jugadores','user',4),
('Jornadas','jornadas','calendar',5),
('Partidos','partidos','soccer-ball',6),
('Actas','actas','clipboard',7),
('Tabla Posiciones','tabla','table',8),
('Goleadores','goleadores','star',9),
('Usuarios','usuarios','lock',10),
('Roles','roles','shield',11);

/* Permisos ADMIN (todo) */
INSERT INTO rol_modulo_permisos
(id_rol, id_modulo, puede_ver, puede_crear, puede_editar, puede_eliminar, puede_registrar)
SELECT 1, id, 1,1,1,1,1 FROM modulos;

/* Permisos ARBITRO */
INSERT INTO rol_modulo_permisos VALUES
(NULL, 3, 6, 1,0,0,0,1),
(NULL, 3, 7, 1,0,0,0,1);

SET FOREIGN_KEY_CHECKS = 1;
