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
     * Récupère la liste des comptes utilisateurs avec les informations
     * des employés associés à ces comptes.
     *
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les comptes utilisateurs de l'application
     */
    public function getComptes(PDO $pdo): ?PDOStatement {
        $sql = "SELECT login, nomRole, nom, prenom, telephone
                FROM Utilisateur
                INNER JOIN RoleUtilisateur
                ON Utilisateur.roleUtilisateur = RoleUtilisateur.id
                INNER JOIN Personne
                ON idPersonne = Personne.id
                ORDER BY nom, prenom;";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
    
            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }
}