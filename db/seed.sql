-- Usar la base de datos tec
USE tec;

-- Crear una tabla de prueba
CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    carrera VARCHAR(50),
    promedio DECIMAL(4,2)
);

-- Poblar con datos iniciales
INSERT INTO alumnos (nombre, carrera, promedio) VALUES 
('Roberto', 'Ingeniería Informática', 95.5),
('Ana', 'Sistemas Computacionales', 88.0),
('Hector', 'Ingeniería Informática', 92.3);