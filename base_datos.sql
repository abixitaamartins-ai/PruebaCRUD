CREATE DATABASE maquillaje;
USE maquillaje;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    marca VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    tipo VARCHAR(50) NOT NULL
);
