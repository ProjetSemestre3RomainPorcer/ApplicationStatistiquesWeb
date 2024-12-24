<?php
namespace services;

use PDO;
use PDOStatement;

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
     * @param \PDO $pdo
     * @return \PDOStatement
     */
    public function getReservations(PDO $pdo): PDOStatement {
        $sql =    "SELECT nom AS Salle, identiteEmploye AS employe, nomActivite AS" 
                . " Activite, DATE_FORMAT(date, '%d/%m/%Y') AS Date, heureDebut AS "
                . "debut, heureFin AS fin, detail, identiteIntervenant AS " 
                . "intervenant, organisme FROM `informations_reservations`";
    
        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        return $stmt;
    }
}