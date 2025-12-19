CREATE DATABASE crud_login;
USE crud_login;


CREATE TABLE usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
email VARCHAR(100),
password VARCHAR(255),
rol ENUM('admin','usuario') NOT NULL
);


CREATE TABLE productos (
id INT AUTO_INCREMENT PRIMARY KEY,
nombre VARCHAR(100),
precio DECIMAL(10,2)
);


INSERT INTO usuarios(nombre,email,password,rol)
VALUES('Admin','admin@mail.com',MD5('12345'),'admin');|

SELECT * FROM usuarios