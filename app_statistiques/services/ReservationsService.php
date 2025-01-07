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
     * Récupère les activités
     *
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les activités
     */
    public function getActivites(PDO $pdo): ?PDOStatement {
        $sql = "SELECT *
                FROM Activite";

        try {
            $stmt = $pdo->query($sql);
            return $stmt;
        } catch (PDOException $e) {
            return null;
        }
    }
}