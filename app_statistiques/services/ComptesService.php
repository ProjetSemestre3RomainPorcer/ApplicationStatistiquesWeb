<?php
namespace services;

use PDO;
use PDOStatement;
//use PDOException;

/**
 * Contient les traitements liés aux comptes utilisateurs.
 * 
 * @author Groupe S3
 */
class ComptesService {

    /**
     * Crée un compte utilisateur
     * @param PDO $pdo l'objet pdo
     * @param string $login l'identifiant de l'utilisateur
     * @param string $pwd le mot de passe de l'utilisateur
     * @param int $role le role de l'utilisateur
     * @param string $nom le nom de l'utilisateur
     * @param string $prenom le prénom de l'utilisateur
     * @param string $tel le numéro de téléphone de l'utilisateur
     * @return bool true si l'insertion à réussi, false sinon
     */
    public function creerUtilisateur(PDO $pdo, string $login, string $pwd,
                                            int $role, string $nom,
                                            string $prenom, ?string $tel): bool {
        $idPersonne = ComptesService::creerPersonne($pdo, $nom, $prenom, $tel, 0);
        if ($idPersonne == -1) {
            return false;
        } // else
        
        try {
            $sql = "INSERT INTO Utilisateur (login, password, roleUtilisateur,
                                             idPersonne) 
                    VALUES (:login, :password, 
                    (SELECT id FROM RoleUtilisateur WHERE id = :role), 
                    :idPersonne)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'login'      => $login,
                             'password'   => sha1($pwd),
                             'role'       => $role,
                             'idPersonne' => $idPersonne ]);
        } catch (PDOException $e){
            // Erreur lors de l'insertion
            return false;
        }
        return true;
    }

    /** 
     * Crée une personne
     * @param PDO $pdo l'objet pdo
     * @param string $nom le nom de la personne
     * @param string $prenom le prénom de la personne
     * @param string $tel le numéro de téléphone de la personne
     * @param int $estExterne 0 si la personne est interne, 1 si
     *            la personne est externe
     * @return string l'id de la personne ou -1 si la création a échouée
     */
    private static function creerPersonne(PDO $pdo, string $nom, string $prenom,
                                   ?string $tel, int $estExterne): string {
        $idPersonne = -1;
        try {
            $sql = "INSERT INTO Personne (nom, prenom, telephone, estExterne) 
                    VALUES (:nom, :prenom, :telephone, :estExterne)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'        => $nom,
                             'prenom'     => $prenom,
                             'telephone'  => $tel,
                             'estExterne' => $estExterne ]);
            $idPersonne = $pdo->lastInsertId();
        } catch(PDOException $e) {
            return $idPersonne; // -1
        }
        return $idPersonne;
    }

    /**
     * Vérifie si une personne avec les noms et prénoms fournis 
     * est déjà présente dans la base de données
     * @param PDO $pdo la connexion à la BD
     * @param string $nom le nom de la personne
     * @param string $prenom le prénom de la personne
     * @return true si la personne existe déjà, false sinon
     */
    public function personneExiste(PDO $pdo, string $nom, string $prenom) {
        $existe = false;
        try {
            $sql = "SELECT nom, prenom 
                    FROM Personne 
                    WHERE nom LIKE :nom 
                    AND prenom LIKE :prenom";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'    => $nom,
                             'prenom' => $prenom ]);
            if ($stmt->rowCount() != 0) {
                $existe = true;
            }
        } catch(PDOException $e) {
            // erreur BD
        }
        return $existe;
    }

    public function utilisateurExiste(PDO $pdo, string $login) {
        $existe = false;
        try {
            $sql = "SELECT login FROM Utilisateur WHERE login LIKE :login";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['login' => $login ]);
            if ($stmt->rowCount() != 0) {
                $existe = true;
            }
        } catch(PDOException $e) {
            // erreur BD
        }
        return $existe;
    }

    /**
     * Récupère la liste des rôles utilisateurs.
     * 
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les rôles utilisateurs trouvés ou null
     *         en cas d'erreur
     */
    public function getRolesUtilisateur(PDO $pdo): PDOStatement {
        try {
            $stmt = $pdo->prepare("SELECT id, nomRole FROM RoleUtilisateur");
            $stmt->execute();

            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }
}