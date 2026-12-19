-- Création de la base de données
CREATE DATABASE gestionTickets;
USE gestionTickets;

-- Table Utilisateur
CREATE TABLE Utilisateur (
    idUtilisateur INT AUTO_INCREMENT PRIMARY KEY,
    Nom VARCHAR(100) NOT NULL,
    Prénom VARCHAR(100) NOT NULL,
    Email VARCHAR(100) UNIQUE NOT NULL,
    Motdepasse VARCHAR(255) NOT NULL,
    Telephone VARCHAR(20),
    Role ENUM('administrateur', 'demandeur', 'technicien') DEFAULT 'demandeur',
    EntitéAdministrative VARCHAR(255)
);

-- Table Etat
CREATE TABLE Etat (
    idEtat INT AUTO_INCREMENT PRIMARY KEY,
    LibelléEtat ENUM('En attente', 'En cours', 'Résolu', 'Fermé','Réouvert') DEFAULT 'En attente'
);

-- Table Catégorie
CREATE TABLE Catégorie (
    idCatégorie INT AUTO_INCREMENT PRIMARY KEY,
    LibelléCatégorie VARCHAR(100) NOT NULL
);

-- Table SousCatégorie
CREATE TABLE SousCatégorie (
    idSousCatégorie INT AUTO_INCREMENT PRIMARY KEY,
    LibelléSousCatégorie VARCHAR(100) NOT NULL,
    idCatégorie INT,
    FOREIGN KEY (idCatégorie) REFERENCES Catégorie(idCatégorie) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Table Ticket
CREATE TABLE Ticket (
    idTicket INT AUTO_INCREMENT PRIMARY KEY,
    Description TEXT NOT NULL,
    dateCreation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Priorité ENUM('Haute', 'Moyenne', 'Basse') DEFAULT 'Basse',
    FichierJoint VARCHAR(255),
    idDemandeur INT,
    idEtat INT,
    idSousCatégorie INT,
    idTechnicien INT,
    FOREIGN KEY (idTechnicien) REFERENCES Utilisateur(idUtilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (idDemandeur) REFERENCES Utilisateur(idUtilisateur) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (idEtat) REFERENCES Etat(idEtat) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (idSousCatégorie) REFERENCES SousCatégorie(idSousCatégorie) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Table Solution
CREATE TABLE Solution (
    idSolution INT AUTO_INCREMENT PRIMARY KEY,
    dateAction TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    Description TEXT NOT NULL,
    FichierJoint VARCHAR(255),
    idTicket INT,
    FOREIGN KEY (idTicket) REFERENCES Ticket(idTicket) ON DELETE CASCADE ON UPDATE CASCADE
);

-- insertions Etats
INSERT INTO Etat (LibelléEtat) VALUES ('En attente'), ('En cours'), ('Résolu'), ('Fermé'), ('Réouvert');

-- insertions Catégories
INSERT INTO Catégorie (LibelléCatégorie) VALUES ('Matériel'), ('Logiciel'), ('Prestation');

-- insertions SousCatégories
INSERT INTO SousCatégorie (LibelléSousCatégorie, idCatégorie) VALUES ('Ordinateur', 1), ('Imprimante', 1), ('Scanner', 1), ('Système d''exploitation', 2), ('Logiciel métier', 2), ('Installation', 3);

-- insertions Utilisateurs (administrateur)
INSERT INTO Utilisateur (Nom, Prénom, Email, Motdepasse, Role, EntitéAdministrative) VALUES ('Dupont', 'Jean', 'admin@example.com', SHA2('admin', 256), 'administrateur', 'Administration');

-- insertions Utilisateurs (technicien)
INSERT INTO Utilisateur (Nom, Prénom, Email, Motdepasse, Role, EntitéAdministrative) VALUES ('Martin', 'Luc', 'technicien@example.com', SHA2('tech', 256), 'technicien', 'Systèmes d’Information et Télécommunications');

-- insertions Utilisateurs (demandeur)
INSERT INTO Utilisateur (Nom, Prénom, Email, Motdepasse, Role, EntitéAdministrative) VALUES ('Dubois', 'Alice', 'demandeur@example.com', SHA2('demandeur', 256), 'demandeur', 'Resources Humaines');
