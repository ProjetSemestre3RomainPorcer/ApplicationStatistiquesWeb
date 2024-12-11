<?php
namespace services;

use PDO;
use PDOStatement;

/**
 * Contient les traitements liés aux comptes utilisateurs.
 * 
 * @author Groupe S3
 */
class ComptesService {

    /**
     * Récupère la liste des comptes utilisateurs.
     *
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les comptes utilisateurs de l'application
     */
    public function creerUtilisateur(PDO $pdo, string $login, string $pwd): PDOStatement {
        $sql = "INSERT INTO Utilisateur (login, password) 
                VALUES (:login, :password)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([ ":login"    => $login,
                        ":password" => $pwd    ]);

        return $stmt;
    }
}