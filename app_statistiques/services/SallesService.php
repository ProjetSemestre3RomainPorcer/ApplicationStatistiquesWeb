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
     * @return array la liste des logiciels avec leur nom,
     *               ou null si une erreur est survenue
     */
    public function getLogiciels(PDO $pdo): array {
        $logiciels = [];

        try {
            $stmt = $pdo->prepare("SELECT id, nom
                                   FROM Logiciel
                                   ORDER BY nom");
            $stmt->execute();

            /* Ajout des logiciels à un tableau */
            while ($type = $stmt->fetch()) {
                $logiciels[] = $type["nom"];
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
        string $nbOrdinateurs, string $imprimante): bool|null {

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
}