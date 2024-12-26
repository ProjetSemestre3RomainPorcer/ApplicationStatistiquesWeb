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
    public function getReservationsFutures(PDO $pdo, string $idUtilisateur): PDOStatement {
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
     * Récupère toutes les réservations faites
     * @param \PDO $pdo le lien avec la base de données
     * @param int $userId l'id de l'utilisateur connecté ssi on ne veut 
     *                    que ses réservations
     * @return \PDOStatement le résultat de la requête
     */
    public function getReservations(PDO $pdo, int $userId = -1, $employeeName = null,
                                    $activityName = null, $roomName = null, 
                                    $minDate = null, $maxDate = null, 
                                    $minHours = null, $maxHours = null): PDOStatement {

        $sql =  "SELECT ir.id AS resaId, idEmploye, ir.nom AS salle, "
              . "identiteEmploye AS employe, nomActivite AS activite,"
              ." DATE_FORMAT(date, '%d/%m/%Y') AS date, heureDebut, heureFin"
              .", detail, identiteIntervenant AS intervenant, organisme, u.id "
              ."AS idUser FROM informations_reservations ir INNER JOIN Personne"
              ." p ON p.id = ir.idEmploye INNER JOIN Utilisateur u ON p.id ="
              ." u.idPersonne";

        /* On cherche les réservations de l'utilisateur connecté */
        if ($userId > -1 && isset($_SESSION["id"])) {
            $sql .= " WHERE u.id = :idUser";
        }  else if ($employeeName != "") {
            $employeeName = "%" . $employeeName . "%";
            $sql .= " WHERE identiteEmploye LIKE :identiteEmploye";
        }

        /* Ajout des éventuels paramètres de la recherche */

        if ($activityName != "") {
            $activityName = "%" . $activityName . "%";
            $sql .= strpos($sql, "WHERE") 
                    ? " AND nomActivite LIKE :activite" 
                    : " WHERE nomActivite LIKE :activite";
        }
        if ($roomName != "") {
            $roomName = "%" . $roomName . "%";
            $sql .= strpos($sql, "WHERE") 
                    ? " AND ir.nom LIKE :salle" 
                    : " WHERE nom LIKE :salle";
        }

        if ($minDate != "") { 
            $sql .= strpos($sql, "WHERE") 
                    ? " AND date >= :minDate" 
                    : " WHERE date >= :minDate";
        }

        
        if ($maxDate != "") { 
            $sql .= strpos($sql, "WHERE") 
                    ? " AND date <= :maxDate" 
                    : " WHERE date <= :maxDate";
        }

        if ($minHours != "") { 
            $sql .= strpos($sql, "WHERE") 
                    ? " AND heureDebut >= :minHours" 
                    : " WHERE heureDebut >= :minHours";
        }

        if ($maxHours != "") { 
            $sql .= strpos($sql, "WHERE") 
                    ? " AND heureFin <= :maxHours" 
                    : " WHERE heureFin <= :maxHours";
        }

        echo "<script>console.log(\"$sql\");</script>";

        $stmt = $pdo->prepare(query: $sql);


        if ($userId > -1 && isset($_SESSION["id"])) {
            $stmt->bindParam("idUser", $userId);
        } else if ($employeeName != "") {
            $stmt->bindParam("identiteEmploye", $employeeName);
        }

        if ($activityName != "") {
            $stmt->bindParam("activite", $activityName);
        }
        if ($roomName != "") {
            $stmt->bindParam("salle", $roomName);
        }
        if ($minDate != "") {
            $stmt->bindParam("minDate", $minDate);
        }
        if ($maxDate != "") {
            $stmt->bindParam("maxDate", $maxDate);
        }
        if ($minHours != "") {
            $stmt->bindParam("minHours", $minHours);
        }
        if ($maxHours != "") {
            $stmt->bindParam("maxHours", $maxHours);
        }
        $stmt->execute();                

        return $stmt;
    }

    /**
     * Vérifie si l'id passé en paramètre est celui d'une réservation
     * @param \PDO $pdo la connexion à la BDD
     * @param int $resaId l'id de la réservation à vérifier
     * @return bool vrai ssi l'id de la réservation est valide
     */
    public function isValidReservationId(PDO $pdo, int $resaId): bool {
       
        $isValidResaId = false;
        $sql = "SELECT DISTINCT id FROM Reservation";

        try {
            $stmt = $pdo->query($sql);
            while (($row = $stmt->fetch()) && !$isValidResaId) {
                $isValidResaId = $row['id'] == $resaId;
            }
            return $isValidResaId;

        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Vérifie si l'id de l'utilisateur est associé à la réservation 
     * liée à l'id de réservation donné
     * @param \PDO $pdo la connexion à la BDD
     * @param int $userId l'id de l'utilisateur connecté
     * @param int $resaId l'id de la réservation
     * @return bool vrai ssi l'utilisateur est à l'origine de la réservation
     */
    public function isUsersReservation(PDO $pdo, int $userId, int $resaId): bool {
        $sql = "SELECT idEmploye FROM Reservation WHERE id = :id";
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $resaId);
            $stmt->execute();

            $row = $stmt->fetch();
            return $row["idEmploye"] == $userId;
        } catch (PDOException $e) { 
            return false;
        }
    }

    /**
     * Tente la suppression d'une réservation à l'aide de son id
     * @param \PDO $pdo la connexion à la BDD
     * @param int $resaId l'id de la réservation à supprimer
     * @return bool vrai ssi la reservation est supprimée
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
}