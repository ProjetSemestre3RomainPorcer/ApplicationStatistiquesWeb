-- CREATION DES TABLES --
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
    organisme VARCHAR(255),
    idActivite INT NOT NULL,
    idSalle INT NOT NULL,
    idEmploye INT NOT NULL,
    idIntervenant INT,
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


-- INSERTION DES DONNEES --
-- RoleUtilisateur
INSERT INTO RoleUtilisateur VALUES ('1','ADMIN');
INSERT INTO RoleUtilisateur VALUES ('2','USER');

-- Activite
INSERT INTO Activite VALUES ('1','Réunion');
INSERT INTO Activite VALUES ('2','Formation');
INSERT INTO Activite VALUES ('3','Entretien de la salle');
INSERT INTO Activite VALUES ('4','Prêt');
INSERT INTO Activite VALUES ('5','Location');
INSERT INTO Activite VALUES ('6','Autre');

-- Logiciel
INSERT INTO Logiciel VALUES ('1','Word');
INSERT INTO Logiciel VALUES ('2','Eclipse');
INSERT INTO Logiciel VALUES ('3','IntelliJ IDEA');
INSERT INTO Logiciel VALUES ('4','Photoshop');
INSERT INTO Logiciel VALUES ('5','Gimp');
INSERT INTO Logiciel VALUES ('6','PowerPoint');
INSERT INTO Logiciel VALUES ('7','LibreOffice Writer');
INSERT INTO Logiciel VALUES ('8','Excel');

-- TypeMateriel
INSERT INTO TypeMateriel VALUES ('1','PC Windows');
INSERT INTO TypeMateriel VALUES ('2','PC Linux');
INSERT INTO TypeMateriel VALUES ('3','PC Portable');
INSERT INTO TypeMateriel VALUES ('4','Tablette');

-- Personne
INSERT INTO Personne VALUES ('1','Dupont','Pierre','2614','0');
INSERT INTO Personne VALUES ('2','Lexpert','Noemie','2614','0');
INSERT INTO Personne VALUES ('3','Dujardin','Océane','2633','0');
INSERT INTO Personne VALUES ('4','Durand','Bill','2696','0');
INSERT INTO Personne VALUES ('5','Dupont','Max',NULL,'0');
INSERT INTO Personne VALUES ('6','Martin','Martin','2678','0');
INSERT INTO Personne VALUES ('7','Legrand','Jean-Pierre','2689','0');
INSERT INTO Personne VALUES ('8','Deneuve','Zoé','2626','0');
INSERT INTO Personne VALUES ('9','Legendre','Noëmie','0600000000','1');
INSERT INTO Personne VALUES ('10','Leroux','Jacques','0600000001','1');
INSERT INTO Personne VALUES ('11','Marin','Hector','0666666666','1');
INSERT INTO Personne VALUES ('12','Tournefeuille','Michel','0655555555','1');

-- Utilisateur
INSERT INTO Utilisateur VALUES ('1','admin','W6ph5Mm5Pz8GgiULbPgzG37mj9g=','1','1');
INSERT INTO Utilisateur VALUES ('2','dupontp','omhNDnQ0G2zxaTMtgB8wmQOUxHg=','2','1');
INSERT INTO Utilisateur VALUES ('3','lexpertn','BDXWg492miscsdPgMLF0HIzIFgk=','2','2');
INSERT INTO Utilisateur VALUES ('4','dujardino','wS97Tr9_czDgF0x1C_UZ2fBZ7jo=','2','3');
INSERT INTO Utilisateur VALUES ('5','durandb','qZk-NkcGgWq6PiVxeFDCbJzQ2J0=','2','4');
INSERT INTO Utilisateur VALUES ('6','dupontm','WJwiM1o4HxItEpIl9cC6MFbtWBE=','2','5');
INSERT INTO Utilisateur VALUES ('7','martinm','SBdD1jK4DTm8J3HRm-PKMAWz-K8=','2','6');
INSERT INTO Utilisateur VALUES ('8','legrandjp','fbisd8CRlPiosbKVxQfnhl3OJtY=','1','7');
INSERT INTO Utilisateur VALUES ('9','deneuvez','73nhFDcvfecWI_fuuVrM-IhmgAs=','2','8');

-- Salle
INSERT INTO Salle VALUES ('1','A6','15','1','0','4','0','3');
INSERT INTO Salle VALUES ('2','salle bleue','18','1','1',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('3','salle ronde','14','1','0',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('4','salle Picasso','15','0','0',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('5','petite salle','7','1','1',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('6','A7','4','0','0',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('7','salle patio','6','0','0',NULL,NULL,NULL);
INSERT INTO Salle VALUES ('8','salle Sydney','20','1','0','16','0','1');
INSERT INTO Salle VALUES ('9','salle Brisbane','22','1','0','18','1','1');

-- DetenirLogiciel
INSERT INTO DetenirLogiciel VALUES ('1','1');
INSERT INTO DetenirLogiciel VALUES ('2','1');
INSERT INTO DetenirLogiciel VALUES ('3','1');
INSERT INTO DetenirLogiciel VALUES ('4','1');
INSERT INTO DetenirLogiciel VALUES ('5','1');
INSERT INTO DetenirLogiciel VALUES ('5','8');
INSERT INTO DetenirLogiciel VALUES ('6','8');
INSERT INTO DetenirLogiciel VALUES ('2','9');
INSERT INTO DetenirLogiciel VALUES ('4','9');
INSERT INTO DetenirLogiciel VALUES ('8','9');

-- Reservation
INSERT INTO Reservation VALUES ('1',STR_TO_DATE('07/10/2024','%d/%m/%Y'),STR_TO_DATE('17h00','%Hh%i'),STR_TO_DATE('19h00','%Hh%i'),'reunion','club gym','4','1','1','9');
INSERT INTO Reservation VALUES ('2',STR_TO_DATE('07/10/2024','%d/%m/%Y'),STR_TO_DATE('15h00','%Hh%i'),STR_TO_DATE('18h00','%Hh%i'),'réunion avec client',NULL,'1','4','1',NULL);
INSERT INTO Reservation VALUES ('3',STR_TO_DATE('07/10/2024','%d/%m/%Y'),STR_TO_DATE('10h00','%Hh%i'),STR_TO_DATE('11h00','%Hh%i'),'Préparation réunion client',NULL,'1','4','5',NULL);
INSERT INTO Reservation VALUES ('4',STR_TO_DATE('08/10/2024','%d/%m/%Y'),STR_TO_DATE('09h00','%Hh%i'),STR_TO_DATE('11h00','%Hh%i'),NULL,NULL,'1','4','2',NULL);
INSERT INTO Reservation VALUES ('5',STR_TO_DATE('08/10/2024','%d/%m/%Y'),STR_TO_DATE('17h00','%Hh%i'),STR_TO_DATE('19h00','%Hh%i'),'AG','club gym','4','1','3','9');
INSERT INTO Reservation VALUES ('6',STR_TO_DATE('09/10/2024','%d/%m/%Y'),STR_TO_DATE('09h00','%Hh%i'),STR_TO_DATE('12h00','%Hh%i'),'tests candidats',NULL,'6','8','7',NULL);
INSERT INTO Reservation VALUES ('7',STR_TO_DATE('07/10/2024','%d/%m/%Y'),STR_TO_DATE('15h00','%Hh%i'),STR_TO_DATE('18h00','%Hh%i'),'présentation maquette',NULL,'1','3','7',NULL);
INSERT INTO Reservation VALUES ('8',STR_TO_DATE('10/10/2024','%d/%m/%Y'),STR_TO_DATE('08h00','%Hh%i'),STR_TO_DATE('18h00','%Hh%i'),'Bureautique',NULL,'2','1','3','10');
INSERT INTO Reservation VALUES ('9',STR_TO_DATE('11/10/2024','%d/%m/%Y'),STR_TO_DATE('08h00','%Hh%i'),STR_TO_DATE('18h00','%Hh%i'),'Bureautique',NULL,'2','1','3','10');
INSERT INTO Reservation VALUES ('10',STR_TO_DATE('07/10/2024','%d/%m/%Y'),STR_TO_DATE('10h00','%Hh%i'),STR_TO_DATE('12h00','%Hh%i'),'accueil nouveau membre',NULL,'1','3','8',NULL);
INSERT INTO Reservation VALUES ('11',STR_TO_DATE('10/10/2024','%d/%m/%Y'),STR_TO_DATE('09h00','%Hh%i'),STR_TO_DATE('12h00','%Hh%i'),'tests candidats',NULL,'6','8','1',NULL);
INSERT INTO Reservation VALUES ('12',STR_TO_DATE('15/10/2024','%d/%m/%Y'),STR_TO_DATE('09h00','%Hh%i'),STR_TO_DATE('10h00','%Hh%i'),'point avec stagiaire',NULL,'1','6','7',NULL);
INSERT INTO Reservation VALUES ('13',STR_TO_DATE('11/10/2024','%d/%m/%Y'),STR_TO_DATE('08h00','%Hh%i'),STR_TO_DATE('17h00','%Hh%i'),'mise à jour logiciels',NULL,'3','8','3',NULL);
INSERT INTO Reservation VALUES ('14',STR_TO_DATE('11/10/2024','%d/%m/%Y'),STR_TO_DATE('08h00','%Hh%i'),STR_TO_DATE('17h00','%Hh%i'),'mise à jour logiciels',NULL,'3','9','7',NULL);
INSERT INTO Reservation VALUES ('15',STR_TO_DATE('16/10/2024','%d/%m/%Y'),STR_TO_DATE('10h00','%Hh%i'),STR_TO_DATE('11h00','%Hh%i'),'visite tuteur IUT',NULL,'1','6','7',NULL);
INSERT INTO Reservation VALUES ('16',STR_TO_DATE('17/10/2024','%d/%m/%Y'),STR_TO_DATE('14h00','%Hh%i'),STR_TO_DATE('15h30','%Hh%i'),'validation maquette',NULL,'1','6','5',NULL);
INSERT INTO Reservation VALUES ('17',STR_TO_DATE('18/10/2024','%d/%m/%Y'),STR_TO_DATE('8h00','%Hh%i'),STR_TO_DATE('13h00','%Hh%i'),'réunion','Mairie','5','1','8','11');
INSERT INTO Reservation VALUES ('18',STR_TO_DATE('18/10/2024','%d/%m/%Y'),STR_TO_DATE('13h00','%Hh%i'),STR_TO_DATE('19h00','%Hh%i'),'réunion','Département','5','1','5','12');
INSERT INTO Reservation VALUES ('19',STR_TO_DATE('18/10/2025','%d/%m/%Y'),STR_TO_DATE('12h00','%Hh%i'),STR_TO_DATE('19h00','%Hh%i'),'réunion','Département','5','1','5','12');

-- SUPPRESSION DES TABLES

-- DROP TABLE DetenirLogiciel;
-- DROP TABLE Reservation;
-- DROP TABLE Utilisateur;
-- DROP TABLE Personne;
-- DROP TABLE Salle;
-- DROP TABLE Logiciel;
-- DROP TABLE RoleUtilisateur;
-- DROP TABLE Activite;
-- DROP TABLE TypeMateriel;