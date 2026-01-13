-- Suppression de la base si elle existe déjà
DROP DATABASE IF EXISTS biblio;

-- Création de la base
CREATE DATABASE biblio
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

-- Utilisation de la base
USE biblio;

-- =========================
-- Table ETUDIANT
-- =========================
CREATE TABLE etudiant (
    CodeEtudiant INT AUTO_INCREMENT,
    Nom VARCHAR(100) NOT NULL,
    Prenom VARCHAR(100) NOT NULL,
    Adresse VARCHAR(255),
    Classe VARCHAR(50),
    PRIMARY KEY (CodeEtudiant)
) ENGINE=InnoDB;

-- =========================
-- Table LIVRE
-- =========================
CREATE TABLE livre (
    CodeLivre INT AUTO_INCREMENT,
    Titre VARCHAR(150) NOT NULL,
    Auteur VARCHAR(100) NOT NULL,
    DateEdition DATE,
    PRIMARY KEY (CodeLivre)
) ENGINE=InnoDB;

-- =========================
-- Table EMPRUNTER
-- =========================
CREATE TABLE emprunter (
    CodeEtudiant INT,
    CodeLivre INT,
    DateEmprunt DATE NOT NULL,
    PRIMARY KEY (CodeEtudiant, CodeLivre),
    CONSTRAINT fk_etudiant
        FOREIGN KEY (CodeEtudiant)
        REFERENCES etudiant(CodeEtudiant)
        ON DELETE CASCADE,
    CONSTRAINT fk_livre
        FOREIGN KEY (CodeLivre)
        REFERENCES livre(CodeLivre)
        ON DELETE CASCADE
) ENGINE=InnoDB;
