<?php
namespace services;

use PDO;
use PDOStatement;
use PDOException;

/**
 * Contient les traitements liés aux réservations des salles.
 * 
 * @author Groupe S3
 */
class ReservationsService {

    /**
     * Récupère les réservations à venir d'un employé
     *
     * @param PDO $pdo l'objet pdo
     * @param string $idUtilisateur id de l'employé
     * @return PDOStatement les réservations à venir de l'employé
     */
    public function getReservationsFutures(PDO $pdo,
                                           string $idUtilisateur): PDOStatement {

        $sql = "SELECT *
                FROM informations_reservations
                WHERE idEmploye = (SELECT idPersonne
                                   FROM Utilisateur
                                   WHERE Utilisateur.id = :idUtilisateur)
                AND date > CURDATE();";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam("idUtilisateur", $idUtilisateur);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Récupère toutes les réservations.
     * 
     * @param PDO $pdo le lien avec la base de données
     * @param int $userId l'id de l'utilisateur connecté ssi on ne veut 
     *                    que ses réservations
     * @return PDOStatement le résultat de la requête
     */
    public function getReservations(PDO $pdo, int $userId = -1,
        $employeeName = null, $activityName = null, $roomName = null, 
        $minDate = null, $maxDate = null,
        $minHours = null, $maxHours = null): ?PDOStatement {

        $sql = "SELECT ir.id AS resaId, idEmploye, ir.nom AS salle, 
                       identiteEmploye AS employe, nomActivite AS activite,
                       DATE_FORMAT(date, '%d/%m/%Y') AS date,
                       heureDebut, heureFin, detail,
                       identiteIntervenant AS intervenant, organisme,
                       Utilisateur.id AS idUser
                FROM informations_reservations ir
                INNER JOIN Personne
                ON Personne.id = ir.idEmploye
                INNER JOIN Utilisateur
                ON Personne.id = Utilisateur.idPersonne";

        $conditions = $parametres = [];

        if ($userId > -1 && isset($_SESSION["id"])) {
            /* L'utilisateur ne veut que ses réservations */
            $conditions[] = "Utilisateur.id = :idUser";
            $parametres[':idUser'] = $userId;
        }  else if ($employeeName != "") { // filtre du nom d'employé
            $conditions[] = "identiteEmploye LIKE :identiteEmploye";
            $parametres[':identiteEmploye'] = "%" . $employeeName . "%";
        }

        /* Récupération des conditions possibles */
        if ($activityName != "") {
            $conditions[] = "nomActivite LIKE :activite";
            $parametres[':activite'] = "%" . $activityName . "%";
        }
        if ($roomName != "") {
            $conditions[] = "ir.nom LIKE :salle";
            $parametres[':salle'] = "%" . $roomName . "%";
        }
        if ($minDate != "") { 
            $conditions[] = "date >= :minDate";
            $parametres[':minDate'] = $minDate;
        }
        if ($maxDate != "") { 
            $conditions[] = "date <= :maxDate";
            $parametres[':maxDate'] = $maxDate;
        }
        if ($minHours != "") { 
            $conditions[] = "heureDebut >= :minHours";
            $parametres[':minHours'] = $minHours;
        }
        if ($maxHours != "") { 
            $conditions[] = "heureFin <= :maxHours";
            $parametres[':maxHours'] = $maxHours;
        }

        // traitement des conditions éventuelles
        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        // tri
        $sql .= " ORDER BY date DESC, ir.nom";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout des éventuels paramètres de la recherche */
            foreach ($parametres as $nomParametre => $valeurParametre) {
                $stmt->bindValue($nomParametre, $valeurParametre);
            }
            
            $stmt->execute();                

            return $stmt;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Récupère toutes les activités
     * @param PDO $pdo le lien avec la base de données
     * @return PDOStatement le résultat de la requête ou null si la base est
     *         inaccessible
     */
    public function getActivites(PDO $pdo): ?PDOStatement {
        $sql = "SELECT id, nomActivite
                FROM Activite";
        try {
            $stmt = $pdo->query($sql);
            return $stmt;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Vérifie si l'id passé en paramètre est celui d'une réservation.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @param int $resaId l'id de la réservation à vérifier
     * @return bool true si l'id de la réservation est valide, false
     *              sinon et null en cas d'erreur
     */
    public function isValidReservationId(PDO $pdo, int $resaId): bool|null {
        $sql = "SELECT id FROM Reservation WHERE id = :resaId";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("resaId", $resaId);
            $stmt->execute();
            
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Vérifie si l'id de l'utilisateur est associé à la réservation 
     * liée à l'id de réservation donné.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @param int $userId l'id de l'utilisateur connecté
     * @param int $resaId l'id de la réservation
     * @return bool true si l'utilisateur est à l'origine de la
     *              réservation, false sinon et null en cas d'erreur
     */
    public function isUsersReservation(PDO $pdo, int $userId, int $resaId): ?bool {
        $sql = "SELECT u.id 
                FROM Reservation r
                INNER JOIN Utilisateur u
                ON u.idPersonne = r.idEmploye 
                WHERE r.id = :id";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $resaId);
            $stmt->execute();

            $row = $stmt->fetch();
            return $row["id"] == $userId;
        } catch (PDOException $e) { 
            return null;
        }
    }

    /**
     * Tente la suppression d'une réservation à l'aide de son id.
     * 
     * @param PDO $pdo la connexion à la BDD
     * @param int $resaId l'id de la réservation à supprimer
     * @return bool true si la reservation est supprimée, false sinon
     */
    public function deleteReservation(PDO $pdo, int $resaId): bool {
        $sql = "DELETE FROM Reservation WHERE id = :id";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $resaId);
            $stmt->execute();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Crée une réservation dans la base de données
     * 
     * @param PDO $pdo la connexion à la base de données
     * @param string $salle la salle dans laquelle se trouve la réservation
     * @param string $employe l'employé réservant la salle
     * @param string $activite l'activité référencé pour la réservation 
     * @param string $date la date à laquelle la salle est réservée
     * @param string $heureDebut l'heure débutant la réservation
     * @param string $heureFin l'heure concluant la réservation
     * @param string $details les informations complémentaires à la réservation
     * @param bool $intervenant vrai si il y a un intervenant
     * @param mixed $nom le nom de l'intervenant, null s'il n'y en a pas
     * @param mixed $prenom le prenom de l'intervenant, null s'il n'y en a pas
     * @param mixed $tel le N° de tel de l'intervenant, null s'il n'y en a pas
     * @param mixed $organisme l'organisme associé à l'intervenant, 
     *              null s'il n'y en a pas
     * @return bool vrai si la création s'est bien déroulée
     */
    public static function creerReservation(PDO $pdo, string $salle,
        string $userId, string $activite, string $date, string $heureDebut,
        string $heureFin, string $details, bool $intervenant, ?string $nom,
        ?string $prenom, ?string $tel, ?string $organisme): bool {

        $pdo->beginTransaction(); // début de transaction

        $idPersonne = null;
        if ($intervenant) {
            $idPersonne = -1;

            /* Récupération de l'identifiant de la "Personne" */
            $idPersonne = ComptesService::creerPersonne($pdo, $nom, $prenom, 
                                                        $tel, 1);
            if ($idPersonne == -1 || $idPersonne === null) { // erreur
                $pdo->rollBack();
                return false;
            }
        }

        try { // tentative d'insertion de la réservation
            $sql = "INSERT INTO Reservation(date, heureDebut, heureFin, detail, 
                                            organisme, idActivite, idSalle, 
                                            idEmploye, idIntervenant) 
                    VALUES (STR_TO_DATE(:date, '%Y-%m-%d'),
                            STR_TO_DATE(:heureDebut, '%H:%i'),
                            STR_TO_DATE(:heureFin, '%H:%i'),
                            :details,:organisme,:idActivite,:idSalle,
                            (SELECT Utilisateur.idPersonne 
                             FROM Utilisateur
                             WHERE Utilisateur.id = :userId),
                            :idIntervenant)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'date'       => $date,
                             'heureDebut' => $heureDebut,
                             'heureFin'       => $heureFin,
                             'details' => $details,
                             'organisme' => $organisme,
                             'idActivite' => $activite,
                             'idSalle' => $salle,
                             'userId' => $userId,
                             'idIntervenant' => $idPersonne
                           ]);
            $pdo->commit();
        } catch (PDOException $e){ // erreur lors de l'insertion
            $pdo->rollBack();
            return false;
        }
        return true;
    }

    /**
     * Vérifie que la salle ne soit pas déja réservé sur une période
     * donnée
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $salle la salle réservée
     * @param string $date la date de la réservation
     * @param string $heureDebut l'heure de début de la réservation
     * @param string $heureFin, l'heure de fin de la réservation
     *            la personne est externe
     * @return bool true si la salle est déjà réservée, false sinon
     */
    public static function dejaReserve(PDO $pdo, string $salle,
                                       string $date, string $heureDebut,
                                       string $heureFin): bool {

        $sql = "SELECT idSalle, date, heureDebut, heurefin
                FROM Reservation
                WHERE idSalle = :salle
                AND date = STR_TO_DATE(:date, '%Y-%m-%d')
                AND STR_TO_DATE(:heureDebut, '%H:%i') < heureFin
                AND STR_TO_DATE(:heureFin, '%H:%i') > heureDebut";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['salle' => $salle,
                        'date'  => $date,
                        'heureDebut' => $heureDebut,
                        'heureFin' => $heureFin     ]);
        
        if($stmt->fetch()) {
            return true; // Salle déjà réservée
        }
        return false;
    }
}