<?php 
namespace services;

use PDO;
use PDOException;

/**
 * Contient les traitements liés aux comptes utilisateurs.
 * 
 * @author Groupe S3
 */
class ComptesServices {

    /**
     * Vérifie l'identifiant et le mot de passe d'un utilisateur.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $login l'identifiant de connexion
     * @param string $password le mot de passe
     * @return mixed la ligne avec l'identifiant de l'utilisateur si
     *         les informations sont valides, false sinon
     */
    public function authentification(PDO $pdo,
                                     string $login, string $password): mixed {

        $sql = "SELECT id
                FROM Utilisateur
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
     * Récupère les informations d'un utilisateur par son identifiant
     * de connexion.
     * 
     * @param PDO $pdo l'objet pdo
     * @param $login l'identifiant de connexion de l'utilisateur
     */
    public function getUserByLogin(PDO $pdo, string $login) {
        $sql = "SELECT nom, prenom, nomRole
                FROM Personne p
                INNER JOIN Utilisateur u
                ON u.idPersonne = p.id
                INNER JOIN RoleUtilisateur r
                ON r.id = u.roleUtilisateur
                WHERE u.login = :login";

        $stmt = $pdo->prepare($sql);

        $stmt->bindParam("login", $login);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row;
    }
}