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
     * @return bool true si l'utilisateur a été authentifié, false sinon
     */
    public function authentification(PDO $pdo, string $login, string $password): bool {

        $sql = "SELECT login, password FROM Utilisateur WHERE login = :login";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam("login", $login);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row && sha1($password) == $row["password"];
    }

    /**
     * Récupère les informations d'un utilisateur par son identifiant
     * de connexion.
     * 
     * @param PDO $pdo l'objet pdo
     * @param $login l'identifiant de connexion de l'utilisateur
     */
    public function getUserInformations(PDO $pdo, string $login) {
        $sql =  "SELECT nom, prenom, nomRole FROM Personne p INNER JOIN Utilisateur "
               ."u ON u.idPersonne = p.id INNER JOIN RoleUtilisateur r ON "
               ."r.id = u.roleUtilisateur WHERE u.login = :login";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("login", $login);
            $stmt->execute();

            $row = $stmt->fetch();

            return $row;
        } catch (PDOException $e) {
            print($e->getMessage());
        }

    }
}