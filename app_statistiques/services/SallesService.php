<?php 
namespace services;

use PDO;
use PDOStatement;
use PDOException;

/**
 * Contient les traitements liés aux salles.
 * 
 * @author Groupe S3
 */
class SallesService {

    /**
     * Récupère la liste des salles avec les informations qui
     * leur sont associées.
     *
     * @param PDO $pdo l'objet pdo
     * @param string $identifiant identifiant de salle à chercher
     * @param int $capaciteMinimale capacité minimale que la salle
     *            doit avoir (0 par défaut)
     * @param bool $hasVideoProjecteur si la salle doit avoir un
     *             vidéo-projecteur, ou null si indifférent (null par défaut)
     * @param bool $hasEcranXXL si la salle doit avoir un écran XXL,
     *             ou null si indifférent (null par défaut)
     * @param int $nbOrdinateurs nombre d'ordinateurs minimal que la
     *                           salle doit posséder (0 par défaut)
     * @param string $typeMateriel l'identifiant du type de matériel
     *               que la salle doit contenir
     * @param array $logicielsInstalles les identifiants des
     *              logiciels que la salle doit contenir
     * @param bool $hasImprimante si la salle doit avoir une imprimante
     *             ou non, ou null si indifférent (null par défaut)
     * @return PDOStatement les salles de l'application répondant aux filtres,
     *         ou null en cas d'erreur de la base de données
     */
    public function getSalles(PDO $pdo,
        string $identifiant = "", int $capaciteMinimale = 0,
        bool $hasVideoProjecteur = null, bool $hasEcranXXL = null,
        int $nbOrdinateurs = 0, string $typeMateriel = "",
        array $logicielsInstalles = [], bool $hasImprimante = null): ?PDOStatement {

        /*
         * Requête pour récupérer la liste des salles, le type de
         * matériel et les logiciels présents s'il y en a.
         */
        $sql = "SELECT Salle.id, Salle.nom, capacite, videoProjecteur,
                       ecranXXL, nbOrdinateurs, imprimante,
                       TypeMateriel.nom AS typeMateriel,
                       GROUP_CONCAT(Logiciel.nom ORDER BY Logiciel.nom
                                    SEPARATOR ', ') AS logiciels
                FROM Salle
                LEFT OUTER JOIN TypeMateriel
                ON idTypeMateriel = TypeMateriel.id
                LEFT OUTER JOIN DetenirLogiciel
                ON DetenirLogiciel.idSalle = Salle.id
                LEFT OUTER JOIN Logiciel
                ON Logiciel.id = DetenirLogiciel.idLogiciel";

        $conditions = $parametres = [];

        /* Récupération des conditions possibles */
        if ($identifiant != "") {
            $conditions[] = "Salle.nom LIKE :identifiant";
            $parametres[':identifiant'] = "%" . $identifiant . "%";
        }
        if ($capaciteMinimale != 0) {
            $conditions[] = "capacite >= :capacite";
            $parametres[':capacite'] = $capaciteMinimale;
        }
        if ($hasVideoProjecteur !== null) {
            $conditions[] = "videoProjecteur = :videoProjecteur";
            $parametres[':videoProjecteur'] = $hasVideoProjecteur ? '1' : '0';
        }
        if ($hasEcranXXL !== null) {
            $conditions[] = "ecranXXL = :ecranXXL";
            $parametres[':ecranXXL'] = $hasEcranXXL ? '1' : '0';
        }
        if ($nbOrdinateurs != 0) {
            $conditions[] = "nbOrdinateurs >= :nbOrdinateurs";
            $parametres[':nbOrdinateurs'] = $nbOrdinateurs;
        }
        if ($typeMateriel != "") {
            $conditions[] = "TypeMateriel.nom LIKE :typeMateriel";
            $parametres[':typeMateriel'] = "%" . $typeMateriel . "%";
        }
        if (count($logicielsInstalles) > 0) {
            /* On prépare une liste de paramètres logiciel1, logiciel2, etc. */
            $parametresLogiciels = [];
            foreach ($logicielsInstalles as $indiceLogiciel => $idLogiciel) {
                $parametreLogiciel = ":logiciel" . $indiceLogiciel;
                $parametresLogiciels[] = $parametreLogiciel;

                $parametres[$parametreLogiciel] = $idLogiciel;
            }

            /*
             * Sous-requête pour s'assurer que la salle contient
             * tous les logiciels demandés.
             */
            $conditions[] = "Salle.id IN (
                SELECT DetenirLogiciel.idSalle
                FROM DetenirLogiciel
                WHERE DetenirLogiciel.idLogiciel IN ("
                    . implode(", ", $parametresLogiciels) . ")
                GROUP BY DetenirLogiciel.idSalle
                HAVING COUNT(DISTINCT DetenirLogiciel.idLogiciel) = "
                    . count($logicielsInstalles) . "
            )";
        }
        if ($hasImprimante !== null) {
            $conditions[] = "imprimante = :hasImprimante";
            $parametres[':hasImprimante'] = $hasImprimante ? '1' : '0';
        }

        // traitement des conditions éventuelles
        if (count($conditions) > 0) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }
        
        /*
         * Pour n'avoir qu'une fois la salle si elle a des logiciels,
         * on ajoute un GROUP BY. Il doit être fait après les WHERE
         */
        $sql .= " GROUP BY Salle.id, Salle.nom, capacite, videoProjecteur,
                          ecranXXL, nbOrdinateurs, imprimante, TypeMateriel.nom";
        
        // tri
        $sql .= " ORDER BY Salle.nom";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout des éventuels paramètres de la recherche */
            foreach ($parametres as $nomParametre => $valeurParametre) {
                $stmt->bindValue($nomParametre, $valeurParametre);
            }

            $stmt->execute();

            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }

    /**
     * Récupère les informations associées à une salle
     *
     * @param PDO $pdo l'objet pdo
     * @param string $id identifiant de salle à chercher
     * @return PDOStatement les informations de la salle,
     *         ou null en cas d'erreur de la base de données
     */
    public function getSalle(PDO $pdo, string $roomId): ?PDOStatement {

        /*
         * Requête pour récupérer les informations, le type de
         * matériel et les logiciels présents s'il y en a.
         */
        $sql = "SELECT Salle.nom, capacite, videoProjecteur,
                       ecranXXL, nbOrdinateurs, imprimante,
                       TypeMateriel.nom AS typeMateriel
                FROM Salle
                LEFT OUTER JOIN TypeMateriel
                ON idTypeMateriel = TypeMateriel.id
                WHERE Salle.id = :id";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout du paramètre d'identifiant */
            $stmt->bindValue("id", $roomId);

            $stmt->execute();

            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }


    /**
     * Récupère les logiciels installés dans une salle
     *
     * @param PDO $pdo l'objet pdo
     * @param string $id identifiant de salle à chercher
     * @return array les noms des logiciels de la salle,
     *         ou null en cas d'erreur de la base de données
     */
    public function getLogicielsSalle(PDO $pdo, string $roomId): ?array {        
        $logicielsInstalles = [];

        /*
         * Requête pour récupérer les informations, le type de
         * matériel et les logiciels présents s'il y en a.
         */
        $sql = "SELECT Logiciel.nom
                FROM DetenirLogiciel
                INNER JOIN Logiciel
                ON idLogiciel = Logiciel.id
                INNER JOIN Salle
                ON idSalle = Salle.id
                WHERE idSalle = :id
                ORDER BY Logiciel.nom";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout du paramètre d'identifiant */
            $stmt->bindValue("id", $roomId);

            $stmt->execute();

            /* Ajout des logiciels à un tableau */
            while ($logiciel = $stmt->fetch()) {
                $logicielsInstalles[] = $logiciel["nom"];
            }
        } catch (PDOException $pbExecution) {
            $logicielsInstalles = null;
        }
        
        return $logicielsInstalles;
    }

    /**
     * Récupère les types de matériel possibles pour une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return array la liste des types de matériel avec leur
     *               nom, ou null si une erreur est survenue
     */
    public function getTypesMateriel(PDO $pdo): array {
        $typesMateriel = [];

        try {
            $stmt = $pdo->prepare("SELECT id, nom
                                   FROM TypeMateriel
                                   ORDER BY nom");
            $stmt->execute();

            /* Ajout des types de matériel à un tableau */
            while ($type = $stmt->fetch()) {
                $typesMateriel[] = $type["nom"];
            }
        } catch (PDOException $pbExecution) {
            $typesMateriel = null;
        }

        return $typesMateriel; // renvoie la liste, ou null en cas d'erreur
    }

    /**
     * Récupère les logiciels installés possibles pour une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return array la liste des logiciels avec leur identifiant et
     *         leur nom, ou null si une erreur est survenue
     */
    public function getLogiciels(PDO $pdo): array {
        $logiciels = [];

        try {
            $stmt = $pdo->prepare("SELECT * FROM Logiciel");
            $stmt->execute();

            /* Ajout des logiciels à un tableau */
            while ($type = $stmt->fetch()) {
                $logiciels[] = $type;
            }
        } catch (PDOException $pbExecution) {
            $logiciels = null;
        }
        return $logiciels; // renvoie la liste, ou null en cas d'erreur
    }

    /**
     * Vérifie si une salle est réservée ou non.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $id identifiant de la salle à vérifier
     * @return bool true si la salle a été reservée, false sinon
     */
    public function isRoomBooked(PDO $pdo, string $id): bool|null {
        $sql = "SELECT id FROM Reservation WHERE idSalle = :id";

        try {
            $stmt = $pdo->prepare($sql);

            /* Ajout du paramètre d'identifiant */
            $stmt->bindValue("id", $id);

            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }

    /**
     * Modifie les informations d'une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $id identifiant de la salle
     * @param string $nom nouveau nom
     * @param string $capacite nouvelle capacité
     * @param string $videoProjecteur présence d'un vidéo-projecteur
     * @param string $ecranXXL présence d'un écran XXL
     * @param string $nbOrdinateurs nouveau nombre d'ordinateurs
     * @param string $imprimante présence d'une imprimante
     * @return bool true si la modification a été effectuée, false sinon
     *              et null si le nom de la salle est déjà utilisé
     */
    public function updateRoomInformation(PDO $pdo, string $id,
        string $nom, string $capacite,
        string $videoProjecteur, string $ecranXXL,
        ?string $nbOrdinateurs, string $imprimante): bool|null {

        /* Mise à null des champs vides */
        if ($nbOrdinateurs == "") { // champ saisi vide
            $nbOrdinateurs = null;
        }
        $videoProjecteur = $videoProjecteur == "unspecified"
                           ? null : ($videoProjecteur == "yes" ? "1" : "0");
        $ecranXXL = $ecranXXL == "unspecified"
                    ? null : ($ecranXXL == "yes" ? "1" : "0");
        $imprimante = $imprimante == "unspecified"
                      ? null : ($imprimante == "yes" ? "1" : "0");
                        
        $sql = "UPDATE Salle
                SET nom = :nom, capacite = :capacite,
                    videoProjecteur = :videoProjecteur, ecranXXL = :ecranXXL,
                    nbOrdinateurs = :nbOrdinateurs, imprimante = :imprimante
                WHERE Salle.id = :id";

        try {
            $stmt = $pdo->prepare($sql);

            /* Affectation des paramètres */
            $stmt->bindParam("nom", $nom);
            $stmt->bindParam("capacite", $capacite);
            $stmt->bindParam("videoProjecteur", $videoProjecteur);
            $stmt->bindParam("ecranXXL", $ecranXXL);
            $stmt->bindParam("nbOrdinateurs", $nbOrdinateurs);
            $stmt->bindParam("imprimante", $imprimante);
            $stmt->bindParam("id", $id);

            $stmt->execute();

            return true; // succès
        } catch (PDOException $pbExecution) {
            if ($pbExecution->errorInfo[1] == 1062) { // duplicate entry error 
                return null; // le nom de la salle est en double 
            }

            return false; // erreur autre
        }
    }

    /**
     * Modifie le type de matériel présent dans une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $id identifiant de la salle
     * @param string $typeMateriel nouveau type de matériel, ou null
     *               pour aucun type de matériel
     * @return bool true si la modification a été effectuée, false sinon
     */
    public function updateRoomEquipment(PDO $pdo, string $id,
                                        ?string $typeMateriel): bool {

        try {
            if ($typeMateriel !== null) {
                /*
                 * Essai d'insertion de type de matériel, sinon
                 * récupération de l'identifiant du matériel présent
                 */
                $sql = "INSERT INTO TypeMateriel (nom)
                        VALUES (:typeMateriel)
                        ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)";

                $stmt = $pdo->prepare($sql);
                $stmt->bindParam("typeMateriel", $typeMateriel);
                $stmt->execute();

                $idTypeMateriel = $pdo->lastInsertId(); // id inséré ou récupéré
            } // else aucun matériel, pas besoin d'id
            
            /* Changement du matériel */
            $sql = "UPDATE Salle
                    SET idTypeMateriel = :idTypeMateriel
                    WHERE id = :id";
                    
            $stmt = $pdo->prepare($sql);

            $stmt->bindParam("id", $id);
            $idTypeMateriel = isset($idTypeMateriel)
                              ? $idTypeMateriel // id inséré ou récupéré
                              : null; // aucun matériel renseigné
            $stmt->bindParam("idTypeMateriel", $idTypeMateriel);

            $stmt->execute();

            return true; // succès
        } catch (PDOException $pbExecution) {
            return false; // erreur
        }
    }

    /**
     * Modifie les logiciels installés dans une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @param string $id identifiant de la salle
     * @param ?array $logiciels nouveaux logiciels, ou null
     *              pour supprimer les logiciels
     * @return bool true si la modification a été effectuée, false sinon
     */
    public function updateRoomSoftware(PDO $pdo, string $id,
                                       ?array $logiciels): bool {

        try {
            /*
             * Suppression des logiciels de la salle pour faciliter
             * les insertions et suppression des logiciels qui ne sont
             * plus présents dans la salle.
             */
            $sql = "DELETE FROM DetenirLogiciel
                    WHERE idSalle = :id";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $id);
            $stmt->execute();

            // début de la requête d'ajout des logiciels à la salle
            $sqlSalle = "INSERT INTO DetenirLogiciel
                         (idLogiciel, idSalle)
                         VALUES ";

            /* Parcours des logiciels à installer */
            $idLogiciels = [];
            foreach ($logiciels as $logiciel) {
                /* Récupération de l'identifiant à insérer */
                $sqlLogiciel = "INSERT INTO Logiciel (nom)
                                VALUES (:logiciel)
                                ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)";
                
                $stmt = $pdo->prepare($sqlLogiciel);
                $stmt->bindParam("logiciel", $logiciel);
                $stmt->execute();

                $idLogiciel = $pdo->lastInsertId(); // id inséré ou récupéré
                $idLogiciels[] = $idLogiciel;

                /* Ajout du logiciel à la requête de la salle */
                $sqlSalle .= "(:logiciel$idLogiciel, :id$idLogiciel),";
            }
            $sqlSalle = substr($sqlSalle, 0, -1); // supprime la dernière virgule

            /* Ajout des logiciels à la salle */
            if ($logiciels !== null && count($logiciels) > 0) {
                $stmt = $pdo->prepare($sqlSalle);
                foreach ($idLogiciels as $idLogiciel) { // ajout des paramètres
                    $stmt->bindValue("id$idLogiciel", $id);
                    $stmt->bindValue("logiciel$idLogiciel", $idLogiciel);
                }
                $stmt->execute();
            }

            return true; // succès
        } catch (PDOException $pbExecution) {
            return false; // erreur
        }
    }

    /**
     * Vérifie si l'id saisi correspond à l'id d'une salle.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @param int $roomId l'id de la salle à vérifier
     * @return bool true si l'id saisie est l'id d'une salle,
     *              false sinon et null en cas d'erreur
     */
     public function isValidRoomId(PDO $pdo, int $roomId): bool|null { 
        $sql = "SELECT id FROM Salle WHERE id = :id";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("id", $roomId);
            $stmt->execute();

            return $stmt->rowCount() > 0;
        } catch (PDOException $pdo) {
            return null;
        }
    }

    /**
     * Tente de supprimer la salle associée à l'id donné de la BDD
     * ainsi que les logiciels qui sont installés dans ladite salle
     * @param PDO $pdo la connexion à la BDD
     * @param int $roomId L'id de la salle à supprimer de la BDD
     * @return bool true si la salle a bien été supprimée, false sinon
     */
    public function deleteRoom(PDO $pdo, int $roomId): bool {
        try {
            /* Transaction pour supprimer la salle puis ses logiciels */
            $pdo->beginTransaction();

            /* Suppression des logiciels associés à la salle */
            $sql = "DELETE FROM DetenirLogiciel WHERE idSalle = :idSalle";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("idSalle", $roomId);
            $stmt->execute();

            /* Suppression de la salle */
            $sql = "DELETE FROM Salle WHERE id = :roomId";
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("roomId", $roomId);
            $stmt->execute();

            /* Les requêtes n'ont pas causé d'erreurs */
            $pdo->commit();
            return true; // Aucune erreur n'est parvenue
        } catch (PDOException $pbBDD) {
            $pdo->rollBack();
            return false;
        }
    }

    /**
     * Vérifie si le nom de la salle saisi est déjà utilisé dans la
     * base de données par une salle déjà enregistrée
     * @param PDO $pdo la connexion à la BDD
     * @param string $roomName le nom à vérifier
     * @return bool true si le nom est déjà utilisé par une autre salle
     */
    public function isRoomNameAlreadyTaken(PDO $pdo, string $roomName): bool|null {
        $sql = "SELECT id FROM Salle WHERE nom = :nom";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("nom", $roomName);
            $stmt->execute();
            return $stmt->rowCount() != 0;
        } catch (PDOException $pbRecuperationIdSalle) {
            return null;
        }
    }

    /**
     * Crée une nouvelle salle en fonction des paramètres donnés
     * @param PDO $pdo le lien à la BDD
     * @param string $roomName le nom de la salle à creer
     * @param string $roomCapacity la capacité de la salle créée
     * @param string $hasProjector si la salle a un projecteur
     * @param string $hasXXLScreen si la salle a un écran XXL
     * @param string $nbComputer le nombre d'ordinateurs dans la salle
     * @param string $hasPrinter si la salle a une imprimante
     * @return int -1 si la salle n'est pas créée dans la BDD
     */
    public function createNewRoom(PDO $pdo, string $roomName, string $roomCapacity,
                                  string $hasProjector, string $hasXXLScreen, 
                                  string $nbComputer, string $hasPrinter): int {

        $projector = $hasProjector == "yes"
                     ? 1 : ($hasProjector == "no" ? 0 : null);
        $xxlScreen = $hasXXLScreen == "yes"
                     ? 1 : ($hasXXLScreen == "no" ? 0 : null);
        $printer = $hasPrinter == "yes" ? 1 : ($hasPrinter == "no" ? 0 : null);
        $nbComputer = $nbComputer != "" ? $nbComputer : null;

        $sql = "INSERT INTO Salle(nom, capacite, videoProjecteur, ecranXXL, 
                nbOrdinateurs, imprimante, idTypeMateriel) 
                VALUES (:nom, :capacite, :projecteur, :ecranXXL, :nbComputer, 
                :imprimante, NULL)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("nom", $roomName); 
            $stmt->bindParam("capacite", $roomCapacity); 
            $stmt->bindParam("projecteur", $projector); 
            $stmt->bindParam("ecranXXL", $xxlScreen); 
            $stmt->bindParam("nbComputer", $nbComputer); 
            $stmt->bindParam("imprimante", $printer); 
            $stmt->execute();

            $idSalle = $pdo->lastInsertId();

            return $idSalle;
        } catch (PDOException $pbInsertion) {
            return -1;
        }
    }
}