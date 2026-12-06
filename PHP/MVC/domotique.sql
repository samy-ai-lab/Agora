-- À importer dans phpMyAdmin (http://localhost/phpmyadmin, onglet « Importer »)
CREATE DATABASE IF NOT EXISTS domotique
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE domotique;

DROP TABLE IF EXISTS capteurs;

CREATE TABLE capteurs (
  id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom    VARCHAR(100) NOT NULL,
  valeur DECIMAL(8,2) NOT NULL,
  unite  VARCHAR(10)  NOT NULL
);

INSERT INTO capteurs (nom, valeur, unite) VALUES
  ('Température salle 1', 21.50, '°C'),
  ('Humidité salle 1',     48.00, '%'),
  ('Luminosité couloir',  320.00, 'lx'),
  ('Pression extérieure', 1013.20, 'hPa');
