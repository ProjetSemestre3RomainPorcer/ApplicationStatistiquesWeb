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
     * Vérifie l'identifiant et le mot de passe d'un utilisateur.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $login l'identifiant de connexion
     * @param string $password le mot de passe
     * @return mixed la ligne avec les informations de l'utilisateur si
     *         les informations de connexion sont valides, false sinon
     */
    public function authentification(PDO $pdo,
                                     string $login, string $password): mixed {

        $sql = "SELECT Utilisateur.id, nom, prenom, nomRole
                FROM Personne
                INNER JOIN Utilisateur
                ON idPersonne = Personne.id
                INNER JOIN RoleUtilisateur r
                ON r.id = roleUtilisateur
                WHERE login = :login
                AND password = :password";

        $stmt = $pdo->prepare($sql);

        // Paramètres
        $stmt->bindParam("login", $login);
        $password = sha1($password); // chiffrement du mot de passe à vérifier
        $stmt->bindParam("password", $password);

        // Recherche de l'utilisateur
        $stmt->execute();
        $row = $stmt->fetch();

        return $row; // utilisateur ou false en cas d'échec
    }

    /**
     * Récupère la liste des comptes utilisateurs avec les informations
     * des employés associés à ces comptes.
     *
     * @param PDO $pdo l'objet pdo
     * @param string $employeeName prénom à chercher
     * @param string $employeeSurname nom à chercher
     * @return PDOStatement les comptes utilisateurs de l'application
     */
    public function getComptes(PDO $pdo,
                               string $employeeName = "",
                               string $employeeSurname = ""): ?PDOStatement {

        $sql = "SELECT Utilisateur.id, login, nomRole, nom, prenom, telephone
                FROM Utilisateur
                INNER JOIN RoleUtilisateur
                ON Utilisateur.roleUtilisateur = RoleUtilisateur.id
                INNER JOIN Personne
                ON idPersonne = Personne.id";

        /* Récupération des conditions possibles */
        $conditions = [];
        if ($employeeName) {
            $conditions[] = "LOWER(prenom) LIKE :employeeName";
        }
        if ($employeeSurname) {
            $conditions[] = "LOWER(nom) LIKE :employeeSurname";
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
     * Supprime le compte utilisateur selon l'id spécifié
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return bool true si la suppression a eu lieu, false sinon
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
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param mixed $userId l'id de l'utilisateur cherché
     * @return bool true si l'utilisateur a des réservations, false sinon,
     *         null en cas de problème dans l'exécution de la requête
     */
    public function hasReservation(PDO $pdo): bool|null {

        if ($pdo == null) {
            return null;
        }
        
        try {
            $userId = HttpHelper::getParam(name: "userId") ?: "";

            $sql = "SELECT COUNT(*) AS nbReservations 
                    FROM informations_reservations infos
                    INNER JOIN Utilisateur u
                    ON infos.idEmploye = u.idPersonne
                    WHERE u.id = :userId";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("userId", $userId);
            $stmt->execute();

            $row = $stmt->fetch();

            return $row["nbReservations"] > 0;
        } catch (PDOException $pbRequete) {
            return null;
        }
    }

    /**
     * Vérifie si un utilisateur existe
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return bool true si l'utilisateur existe, false sinon,
     *         null en cas de problème dans l'exécution de la requête
     */
    public function doesUserExists($pdo): bool|null {

        $userId = HttpHelper::getParam(name: "userId") ?: "";
        $isUserExisting = false;

        if ($pdo == null) {
            return null;
        }

        try {

            $stmt = $pdo->query("SELECT id FROM Utilisateur");
            while ($row = $stmt->fetch()) {
                if ($row["id"] == $userId) {
                    $isUserExisting = true;
                }
            }
                 
        } catch (PDOException $pbRequete) {
            return null;
        }

        return $isUserExisting;
    }
}