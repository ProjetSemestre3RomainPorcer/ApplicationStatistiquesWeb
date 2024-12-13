<?php
namespace services;

use Exception;
use PDO;
use PDOStatement;
use PDOException;
use yasmf\HttpHelper;

/**
 * Contient les traitements liés aux comptes utilisateurs.
 * 
 * @author Groupe S3
 */
class ComptesService {

    /**
     * Récupère la liste des comptes utilisateurs avec les informations
     * des employés associés à ces comptes.
     *
     * @param PDO $pdo l'objet pdo
     * @param string $employeeName nom à chercher
     * @param string $employeeSurname prénom à chercher
     * @return PDOStatement les comptes utilisateurs de l'application
     */
    public function getComptes(PDO $pdo,
                               string $employeeName = "",
                               string $employeeSurname = ""): ?PDOStatement {

        $sql = "SELECT login, Utilisateur.id, nomRole, nom, prenom, telephone
                FROM Utilisateur
                INNER JOIN RoleUtilisateur
                ON Utilisateur.roleUtilisateur = RoleUtilisateur.id
                INNER JOIN Personne
                ON idPersonne = Personne.id";

        /* Récupération des conditions possibles */
        $conditions = [];
        if ($employeeName) {
            $conditions[] = "LOWER(nom) LIKE :employeeName";
        }
        if ($employeeSurname) {
            $conditions[] = "LOWER(prenom) LIKE :employeeSurname";
        }

        // traitement des possibles conditions
        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        // tri
        $sql .= " ORDER BY nom, prenom;";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout des éventuels paramètres de la recherche */
            if ($employeeName) {
                $employeeName = "%" . $employeeName . "%";
                $stmt->bindParam("employeeName", $employeeName);
            }
            if ($employeeSurname) {
                $employeeSurname = "%" . $employeeSurname . "%";
                $stmt->bindParam("employeeSurname", $employeeSurname);
            }

            $stmt->execute();
    
            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }

    /**
     * Supprime le compte utilisateur avec l'id de ce dernier dans l'url
     * @param \PDO $pdo la base de donnée pù supprimer l'utilisateur
     * @return bool ssi la suppression s'est bien déroulée
     */
    public function deleteComptes(PDO $pdo): bool {
        
        try {
            $userId = HttpHelper::getParam(name: "userId") ?: "";

            $sql = "DELETE FROM Utilisateur WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $userId);
            $stmt->execute();
        } catch (PDOException $pbRequete) {
            return false;
        }

        /* L'exécution s'est faite correctement */
        return true;
    }

    /**
     * Vérifie si un utilisateur a des réservations
     * @param \PDO $pdo La base de données associée
     * @param mixed $userId L'id de l'utilisateur cherché
     * @return bool ssi la requête s'est bien effectuée
     */
    public function hasReservation(PDO $pdo): bool {
        try {
            $userId = HttpHelper::getParam(name: "userId") ?: "";

            echo "<script>console.log('Debug Objects: " . var_dump($row) . "' );</script>";

            $sql = "SELECT COUNT(*) AS nbReservations 
                    FROM informations_reservations infos
                    INNER JOIN Utilisateur u
                    ON infos.idEmploye = u.idPersonne
                    WHERE u.id = :userId";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("userId", $userId);
            $stmt->execute();

            $row = $stmt->fetch();
            echo "<script>console.log('Debug Objects: " . ($row["nbReservations"]) . "' );</script>";

            return $row["nbReservations"] > 0;
        } catch (PDOException $e) {
            throw new Exception($e->getMessage());
        }
    }

    public function doesUserExists($pdo) {

        $userId = HttpHelper::getParam(name: "userId") ?: "";
        $isUserExisting = false;

        try {

            $stmt = $pdo->query("SELECT id FROM Utilisateur");
            while ($row = $stmt->fetch()) {
                if ($row["id"] == $userId) {
                    $isUserExisting = true;
                }
            }
                 
        } catch (PDOException $pbRequete) {
            // TODO ==> rediriger vers page d'erreur (code 500)
        }

        return $isUserExisting;
    }
}