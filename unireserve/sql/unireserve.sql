-- Crear base de datos
CREATE DATABASE unireserve;
USE unireserve;

-- Tabla Usuarios
create table usuario(
    idusuario int primary key,
    nombre varchar(100),
    apellido varchar(100) ,
    correo varchar(100) UNIQUE,
    contrasena varchar(255) ,
    rol enum('estudiante', 'docente', 'administrador'),
    estado enum('activo', 'inactivo', 'suspendido'),
    fecha_registro datetime 
);

-- Tabla Recurso
Create table Recurso (
    idrecurso int primary key,
    nombre varchar(100),
    tipo enum('salon', 'laboratorio', 'equipo'),
    ubicacion enum(150),
    capacidad int,
    estado enum('disponible', 'mantenimiento', 'prestado'),
    descripción text,
    fecha_registro datetime
);

-- Tabla Reservas
Create table Reservas (
    idreserva int primary key,
    idusuario int,
    idrecurso int,
    fecha date,
    hora_inicio time,
    hora_fin time,
    estado enum('pendiente', 'aprobada', 'rechazada', 'cancelada', 'finalizada'),
    motivo varchar(255),
    fecha_reserva time,
    Foreign key (idusuario) references Usuario (idusuario),
    Foreign key (idrecurso) references Recurso (idrecurso)
);

Create table Historial (
    idhistorial int primary key,
    accion varchar(50),
    usuario varchar(100),
    fecha date,
    detalle text,
    idusuario int,
    Foreign key (idusuario) references Usuario (idusuario)
);

-- Datos de prueba
INSERT INTO Usuario (idusuario, nombre, apellido, correo, contrasena, rol) VALUES
(1, 'Juan', 'Perez', 'juan@umg.edu.gt', MD5('12345'), 'estudiante'),
(2, 'Maria', 'Lopez', 'maria@umg.edu.gt', MD5('12345'), 'docente'),
(3, 'Admin', 'Sistema', 'admin@umg.edu.gt', MD5('admin123'), 'admin');

INSERT INTO Recurso (idrecurso, nombre, tipo, ubicacion, capacidad) VALUES
(1, 'Salon A-101', 'salon', 'Edificio A', 40),
(2, 'Laboratorio Computo', 'laboratorio', 'Edificio C', 30),
(3, 'Proyector Epson', 'equipo', 'Bodega', 1);