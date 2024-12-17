-- Données sans dépendances
CREATE TABLE Activite (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nomActivite VARCHAR(100) NOT NULL
);

CREATE TABLE Logiciel (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL
);

CREATE TABLE TypeMateriel (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL
);

CREATE TABLE RoleUtilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nomRole VARCHAR(25) NOT NULL
);

-- Données avec dépendances
CREATE TABLE Salle (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    capacite INT NOT NULL CHECK(capacite >= 0),
    videoProjecteur BOOLEAN DEFAULT FALSE,
    ecranXXL BOOLEAN DEFAULT FALSE,
    nbOrdinateurs INT CHECK(nbOrdinateurs >= 0),
    imprimante BOOLEAN,
    idTypeMateriel INT,
    CONSTRAINT fk_salle_materiel FOREIGN KEY (idTypeMateriel) REFERENCES TypeMateriel(id)
);

CREATE TABLE Personne (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    telephone VARCHAR(10) CHECK(telephone REGEXP '^([0-9]{4}|[0-9]{10})$'),
    estExterne BOOLEAN NOT NULL
);

CREATE TABLE Utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    roleUtilisateur INT NOT NULL,
    idPersonne INT NOT NULL,
    CONSTRAINT fk_roleUtilisateur FOREIGN KEY (roleUtilisateur) REFERENCES RoleUtilisateur(id),
    CONSTRAINT fk_idPersonne FOREIGN KEY (idPersonne) REFERENCES Personne(id)
);

CREATE TABLE Reservation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    date DATE NOT NULL,
    heureDebut TIME NOT NULL,
    heureFin TIME NOT NULL,
    detail VARCHAR(255),
    idActivite INT NOT NULL,
    idSalle INT NOT NULL,
    idEmploye INT NOT NULL,
    idIntervenant INT NOT NULL,
    CONSTRAINT ordre_heure CHECK(heureFin > heureDebut),
    CONSTRAINT fk_idActivite FOREIGN KEY (idActivite) REFERENCES Activite(id),
    CONSTRAINT fk_idSalle FOREIGN KEY (idSalle) REFERENCES Salle(id),
    CONSTRAINT fk_idEmploye FOREIGN KEY (idEmploye) REFERENCES Personne(id),
    CONSTRAINT fk_idIntervenant FOREIGN KEY (idIntervenant) REFERENCES Personne(id)
);

-- Classe d'association
CREATE TABLE DetenirLogiciel (
    idLogiciel INT,
    idSalle INT,
    CONSTRAINT fk_detenirlogiciel_logiciel FOREIGN KEY (idLogiciel) REFERENCES Logiciel(id),
    CONSTRAINT fk_detenirlogiciel_salle FOREIGN KEY (idSalle) REFERENCES Salle(id),
    PRIMARY KEY (idLogiciel, idSalle)
);