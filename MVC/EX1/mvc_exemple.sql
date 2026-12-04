CREATE DATABASE IF NOT EXISTS mvc_exemple CHARACTER SET utf8mb4;

USE mvc_exemple;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL
);

INSERT INTO users (nom, prenom) VALUES
    ('Martin', 'Alice'),
    ('Durand', 'Hugo'),
    ('Bernard', 'Chloe');
