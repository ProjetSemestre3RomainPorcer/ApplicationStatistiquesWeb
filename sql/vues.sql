CREATE VIEW informations_reservations AS
SELECT Reservation.id, Salle.nom, employe.id AS idEmploye,
       CONCAT(employe.prenom, " ", employe.nom) AS identiteEmploye,
       nomActivite, Reservation.date, heureDebut, heureFin, detail,
       CONCAT(intervenant.prenom, " ", intervenant.nom) AS identiteIntervenant,
       organisme
FROM Reservation
INNER JOIN Salle
ON idSalle = Salle.id
INNER JOIN Personne employe
ON idEmploye = employe.id
INNER JOIN Activite
ON idActivite = Activite.id
LEFT OUTER JOIN Personne intervenant
ON idIntervenant = intervenant.id;