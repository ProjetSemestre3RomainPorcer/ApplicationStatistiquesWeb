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
     * Crée un compte utilisateur
     * 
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
        // TODO transactions
        $idPersonne = ComptesService::creerPersonne($pdo, $nom, $prenom, $tel, 0);
        if ($idPersonne == -1) { // Echec de la création d'une personne
            return false;
        } // else
        
        try {

            /* Tentative d'insertion d'un utilisateur dans la BDD */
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
     * 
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
        $idPersonne = -1; // Echec de la création d'une personne
        try {
            /* Tente d'insérer une personne dans la base de données */
            $sql = "INSERT INTO Personne (nom, prenom, telephone, estExterne) 
                    VALUES (:nom, :prenom, :telephone, :estExterne)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'        => $nom,
                             'prenom'     => $prenom,
                             'telephone'  => $tel,
                             'estExterne' => $estExterne ]);
            $idPersonne = $pdo->lastInsertId();
        } catch(PDOException $e) {
            var_dump($e->getMessage());
            return $idPersonne; // -1 <=> Echec de la création
        }
        return $idPersonne;
    }

    /**
     * Vérifie si une personne avec les noms et prénoms fournis 
     * est déjà présente dans la base de données
     * 
     * @param PDO $pdo la connexion à la BD
     * @param string $nom le nom de la personne
     * @param string $prenom le prénom de la personne
     * @return true ssi la personne existe déjà
     */
    public function personneExiste(PDO $pdo, string $nom, string $prenom):bool {
        /* Par défaut on considère que la personne n'existe pas */
        $doesPersonExists = false;

        try {
            /* On vérifie si une personne avec le même nom et le même prénom
             * est enregistré dans la BDD */
            $sql = "SELECT nom, prenom 
                    FROM Personne 
                    WHERE nom LIKE :nom 
                    AND prenom LIKE :prenom";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'    => $nom,
                             'prenom' => $prenom ]);

            /* Si au moins 1 personne est répertorié avec le nom et 
             * le prénom passé en paramètres */
            if ($stmt->rowCount() != 0) { 
                $doesPersonExists = true;
            }
        } catch(PDOException $e) {
            // erreur BD
        }
        return $doesPersonExists;
    }

    /**
     * Vérifie si un utilisateur avec l'identifiant fournis 
     * est déjà présent dans la base de données
     * 
     * @param PDO $pdo la connexion à la BD
     * @param string $login l'identifiant de l'utilisateur
     * @return true ssi la personne existe déjà
     */
    public function utilisateurExiste(PDO $pdo, string $login): bool {
        
        /* Par défaut on considère que l'utilisateur n'existe pas */
        $doesUserExists = false;       
         try {
            $sql = "SELECT login FROM Utilisateur WHERE login LIKE :login";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['login' => $login ]);
            if ($stmt->rowCount() != 0) {
                $doesUserExists = true;
            }
        } catch(PDOException $e) {
            // erreur BD
        }
        return $doesUserExists;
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
}