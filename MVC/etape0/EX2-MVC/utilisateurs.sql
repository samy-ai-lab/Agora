USE domotique;

DROP TABLE IF EXISTS utilisateurs;

CREATE TABLE utilisateurs (
  id               INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom              VARCHAR(50)  NOT NULL,
  prenom           VARCHAR(50)  NOT NULL,
  email            VARCHAR(255) NOT NULL UNIQUE,
  mot_de_passe     VARCHAR(255) NOT NULL,
  date_inscription DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES
  ('Ganova', 'Laurine', 'laurine.ganova@example.com', '$2y$10$PO0oS3Hflw5AzHXqLz/uw.Kjgcs8D8hzDJxdZivHXQapTW2Ypo1s6'),
  ('Die', 'Solene', 'solene.die@example.com', '$2y$10$PO0oS3Hflw5AzHXqLz/uw.Kjgcs8D8hzDJxdZivHXQapTW2Ypo1s6'),
  ('Parrel-Turpeau', 'Flavie', 'flavie.parrel-turpeau@example.com', '$2y$10$PO0oS3Hflw5AzHXqLz/uw.Kjgcs8D8hzDJxdZivHXQapTW2Ypo1s6');