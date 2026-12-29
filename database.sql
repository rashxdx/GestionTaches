CREATE DATABASE IF NOT EXISTS gestion_taches
CHARACTER SET utf8mb4;

USE gestion_taches;

CREATE TABLE IF NOT EXISTS taches (
    id INT(11) NOT NULL AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    categorie VARCHAR(50) NOT NULL,
    priorite VARCHAR(50) NOT NULL,
    date_echeance DATE NOT NULL,
    terminee TINYINT(1) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;