CREATE DATABASE biblioteca;
USE biblioteca;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);


INSERT INTO usuarios (username, password) 
VALUES ('admin', '<?= password_hash("admin123", PASSWORD_DEFAULT); ?>');
