
CREATE DATABASE espace_membre;


USE espace_membre;
CREATE table formations (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE
);

CREATE TABLE membres(
    ID INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(150) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    formation_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (formation_id)
    REFERENCES formations(id)
    ON DELETE RESTRICT
);

CREATE TABLE connexions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    membre_id INT NOT NULL,
    connected_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (membre_id)
    REFERENCES membres(id)
    ON DELETE CASCADE
);

SHOW TABLES;

DESCRIBE formations;
DESCRIBE membres;
DESCRIBE connexions;