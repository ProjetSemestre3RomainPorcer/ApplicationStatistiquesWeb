<?php 
namespace services;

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
     * Crée un compte utilisateur.
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $login l'identifiant de l'utilisateur
     * @param string $pwd le mot de passe de l'utilisateur
     * @param int $role le role de l'utilisateur
     * @param string $nom le nom de l'utilisateur
     * @param string $prenom le prénom de l'utilisateur
     * @param string $tel le numéro de téléphone de l'utilisateur
     * @param bool $creerPersonne true si l'utilisateur n'a pas de
     *        personne associée, false s'il en a déjà une
     * @return bool true si l'insertion à réussi, false sinon
     */
    public function creerUtilisateur(PDO $pdo, string $login, string $pwd,
                                     int $role, string $nom, string $prenom,
                                     ?string $tel, bool $creerPersonne): bool {
        
        $pdo->beginTransaction();
        $idPersonne = -1;

        /* Récupération de l'identifiant de la "Personne" */
        if ($creerPersonne) { // création de la personne associée au compte
            $idPersonne
            = ComptesService::creerPersonne($pdo, $nom, $prenom, $tel, 0);

            if ($idPersonne == -1) { // erreur
                $pdo->rollBack();
                return false;
            }
        } else { // personne déjà présente dans la base de données
            $idPersonne = ComptesService::getPersonneId($pdo, $nom, $prenom);
        }

        try { // tentative d'insertion de l'utilisateur
            $sql = "INSERT INTO Utilisateur (login, password,
                                             roleUtilisateur, idPersonne) 
                    VALUES (:login, :password, 
                            (SELECT id FROM RoleUtilisateur WHERE id = :role), 
                            :idPersonne)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'login'      => $login,
                             'password'   => sha1($pwd),
                             'role'       => $role,
                             'idPersonne' => $idPersonne ]);
            $pdo->commit();
        } catch (PDOException $e){ // erreur lors de l'insertion
            $pdo->rollBack();
            return false;
        }
        return true;
    }

    /** 
     * Crée une personne.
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

        $idPersonne = -1; // pour échec de la création de la personne
        try { // tentative d'insertion de la personne
            $sql = "INSERT INTO Personne (nom, prenom, telephone, estExterne) 
                    VALUES (:nom, :prenom, :telephone, :estExterne)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'        => $nom,
                             'prenom'     => $prenom,
                             'telephone'  => $tel,
                             'estExterne' => $estExterne ]);
            $idPersonne = $pdo->lastInsertId();
        } catch(PDOException $e) {
            return $idPersonne; // échec de la création donc -1
        }
        return $idPersonne;
    }

    /**
     * Vérifie si une personne avec les noms et prénoms fournis 
     * est déjà présente dans la base de données.
     * 
     * @param PDO $pdo la connexion à la BD
     * @param string $nom le nom de la personne
     * @param string $prenom le prénom de la personne
     * @return true si la personne existe déjà, false sinon
     */
    public function personneExiste(PDO $pdo, string $nom, string $prenom):bool {
        $doesPersonExists = false; // pour contrôle d'initialisation

        try {
            /*
             * On vérifie si une personne avec le même nom et
             * le même prénom est enregistré dans la base de données.
             */
            $sql = "SELECT nom, prenom 
                    FROM Personne 
                    WHERE nom LIKE :nom 
                    AND prenom LIKE :prenom";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'nom'    => $nom,
                             'prenom' => $prenom ]);

            /* Si une personne est trouvée alors la personne existe */
            $doesPersonExists = $stmt->rowCount() != 0;
        } catch(PDOException $e) {
            // erreur de base de données
        }
        return $doesPersonExists;
    }

    /**
     * Vérifie si un utilisateur avec l'identifiant fournis 
     * est déjà présent dans la base de données.
     * 
     * @param PDO $pdo la connexion à la BD
     * @param string $login l'identifiant de l'utilisateur
     * @return true si la personne existe déjà, false sinon
     */
    public function utilisateurExiste(PDO $pdo, string $login): bool {
        $doesUserExists = false; // pour contrôle d'initialisation   

        try {
            $sql = "SELECT login FROM Utilisateur WHERE login LIKE :login";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(['login' => $login ]);

            /* Si un utilisateur est trouvé alors l'utilisateur existe */
            $doesUserExists = $stmt->rowCount() != 0;
        } catch(PDOException $e) {
            // erreur base de données
        }
        return $doesUserExists;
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
        string $name, ?string $phone_number): bool {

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
    
    /**
     * Supprime le compte utilisateur selon l'id spécifié
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $userId l'identifiant de l'utilisateur à supprimer
     * @return bool true si la suppression a eu lieu, false sinon
     */
    public function deleteCompte(PDO $pdo, string $userId): bool {
        $sql = "DELETE FROM Utilisateur WHERE id = :id";

        try {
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
     * Vérifie si un utilisateur a des réservations.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $userId l'id de l'utilisateur cherché
     * @return bool true si l'utilisateur a des réservations, false sinon,
     *         null en cas de problème dans l'exécution de la requête
     */
    public function hasReservation(PDO $pdo, string $userId): ?bool {
        $sql = "SELECT COUNT(*) AS nbReservations 
                FROM informations_reservations infos
                INNER JOIN Utilisateur u
                ON infos.idEmploye = u.idPersonne
                WHERE u.id = :userId";

        try {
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
     * Vérifie si un utilisateur existe.
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return bool true si l'utilisateur existe, false sinon,
     *         null en cas de problème dans l'exécution de la requête
     */
    public function doesUserExists(PDO $pdo, string $userId): ?bool {
        try {
            $stmt = $pdo->prepare("SELECT id FROM Utilisateur WHERE id = :id");
            $stmt->bindParam("id", $userId);
            $stmt->execute();

            return $stmt->rowCount() > 0; // utilisateur trouvé ou non
        } catch (PDOException $pbRequete) {
            return null;
        }
    }

    /**
     * Récupère l'identifiant d'une personne.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $lastname le nom de famille
     * @param string $firstname le prénom
     * @return string l'identifiant de la personne, null si elle n'existe pas
     */
    public function getPersonneId(PDO $pdo,
                                  string $lastname, string $firstname): ?string {

        try {
            $stmt = $pdo->prepare("SELECT id
                                   FROM Personne
                                   WHERE nom = :lastname
                                   AND prenom = :firstname");

            $stmt->bindParam("lastname", $lastname);
            $stmt->bindParam("firstname", $firstname);
            $stmt->execute();

            return $stmt->fetch()['id'];
        } catch (PDOException $pbRequete) {
            return null;
        }
    }

    /**
     * Vérifie si une personne possède un compte.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $personneId l'identifiant de la personne
     * @return bool true si la personne a un compte, false sinon,
     *              null en cas d'erreur
     */
    public function hasUserAccount(PDO $pdo, string $personneId): ?bool {
        try {
            $stmt = $pdo->prepare("SELECT id
                                   FROM Utilisateur
                                   WHERE idPersonne = :id");

            $stmt->bindParam("id", $personneId);
            $stmt->execute();
            
            return $stmt->fetch() ? true : false;
        } catch (PDOException $pbRequete) {
            return null;
        }
    }
}