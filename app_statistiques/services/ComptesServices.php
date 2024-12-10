<?php 
namespace services;

use PDO;
use PDOException;

session_start();
class ComptesServices {


    public function authentification(PDO $pdo, string $login, string $password): bool {

        $sql = "SELECT login, password FROM Utilisateur WHERE login = :login";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam("login", $login);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row && sha1($password) == $row["password"];
    }

    /**
     * Get the user's informations linked to the login associated to it
     * @param $login the login associated to a user's informations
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
?>