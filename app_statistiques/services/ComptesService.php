<?php 
namespace services;

use PDO;
use PDOStatement;
use PDOException;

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
     * Récupère toutes les informations d'un compte.
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $userId identifiant de l'utilisateur à chercher
     * @return PDOStatement informations de l'utilisateur ou null si
     *         utilisateur introuvable
     */
    public function getInformationsUtilisateur(PDO $pdo,
                                               string $userId): ?PDOStatement {

        $sql = "SELECT nom, prenom, telephone, login,
                       Utilisateur.roleUtilisateur, nomRole
                FROM Utilisateur
                INNER JOIN Personne
                ON idPersonne = Personne.id
                INNER JOIN RoleUtilisateur
                ON Utilisateur.roleUtilisateur = RoleUtilisateur.id
                WHERE Utilisateur.id = :idUtilisateur";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("idUtilisateur", $userId);

            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Récupère la liste des rôles utilisateurs.
     * 
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les rôles utilisateurs trouvés ou null
     *         en cas d'erreur
     */
    public function getRolesUtilisateur(PDO $pdo): ?PDOStatement {
        try {
            $stmt = $pdo->prepare("SELECT id, nomRole FROM RoleUtilisateur");
            $stmt->execute();

            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }

    /**
     * Modifie le nom et/ou prénom et/ou numéro de téléphone
     * d'un utilisateur.
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $userId identifiant de l'utilisateur
     * @param string $name nouveau prénom
     * @param string $surname nouveau nom
     * @param string $phone_number nouveau numéro de téléphone
     * @return bool true si la requête a réussie, false sinon
     */
    public function updateInformationsPersonne(PDO $pdo,
        string $userId, string $surname,
        string $name, string $phone_number): bool {

        $sql = "UPDATE Personne
                SET nom = :surname, prenom = :name, telephone = :phone_number
                WHERE Personne.id = (SELECT idPersonne
                                     FROM Utilisateur
                                     WHERE Utilisateur.id = :userId)";

        try {
            $stmt = $pdo->prepare($sql);

            /* Affectation des paramètres */
            $stmt->bindParam("userId", $userId);
            $stmt->bindParam("surname", $surname);
            $stmt->bindParam("name", $name);
            $stmt->bindParam("phone_number", $phone_number);

            $stmt->execute();
            return true; // succès
        } catch (PDOException $pbExecution) {
            return false; // erreur
        }
    }

    /**
     * Modifie un des champs d'un utilisateur (parmi 'login', 'password'
     * et 'roleUtilisateur').
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $userId identifiant de l'utilisateur
     * @param string $fieldName nom du champ à modifier
     * @param string $newValue nouvelle valeur
     * @return bool true si la requête a réussie, false sinon
     */
    public function updateChampUtilisateur(PDO $pdo, string $userId,
                                           string $fieldName,
                                           string $newValue): bool {

        $sql = "UPDATE Utilisateur
                SET " . $fieldName . " = :newValue
                WHERE id = :userId";

        try {
            $stmt = $pdo->prepare($sql);

            /* Affectation des paramètres */
            $stmt->bindParam("userId", $userId);
            if ($fieldName == "password") {
                /* Chiffrement si le mot de passe est modifié */
                $newValue = sha1($newValue);
            }
            $stmt->bindParam("newValue", $newValue);

            $stmt->execute();
            return true; // succès
        } catch (PDOException $pbExecution) {
            return false; // erreur
        }
    }
}