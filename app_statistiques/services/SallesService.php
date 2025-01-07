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
        *         salle doit posséder (0 par défaut)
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
     * Vérifie si l'id de la salle passée en paramètre est associée
     * à une salle réservée
     * @param \PDO $pdo La connexion à la BDD
     * @param int $roomId l'id de la salle à vérifier
     * @return bool <p>
     *                 vrai ssi la salle est réservée au moins 1 fois
     *                 Cependant, si une erreur se produit, la méthode
     *                 renvoie null
     *              </p>
     */
    public function isRoomReserved(PDO $pdo, int $roomId): bool|null {

        /* La salle est considérée comme non réservée au départ */
        $isReserved = false;

        /* Récupération des id de salles réservées */
        $sql = "SELECT DISTINCT idSalle FROM Reservation";
        try {
            $stmt = $pdo->query($sql);
        } catch (PDOException $pdo) { 
            return null;
        }

        while (($row = $stmt->fetch()) && !$isReserved) {
            /* 
             * Si la salle n'est pas trouvée comme réservée
             * ou que la liste des salles réservées n'est pas
             * épuisée
             */

            if ($row["idSalle"] == $roomId) {
                $isReserved = true;
            }
        }

        return $isReserved;
    }

    /**
     * Vérifie si l'id saisi correspond à l'id d'une salle
     * @param \PDO $pdo la connexion à la BDD
     * @param int $roomId l'id de la salle à vérifier
     * @return bool <p>
     *                 vrai ssi l'id saisie est l'id d'une salle
     *                 Cependant, si une erreur se produit, la méthode
     *                 renvoie null
     *              </p>     */
    public function isValidRoomId(PDO $pdo, int $roomId): bool|null { 
        
        /* On part du principe que l'id est érroné */
        $isValidId = false;

        /* Récupération des id de salles */
        $sql = "SELECT id FROM Salle";
        try {
            $stmt = $pdo->query($sql);
        } catch (PDOException $pdo) {
            return null;
        }

        /* Vérification de l'id */
        while (($row = $stmt->fetch()) && !$isValidId) {
            if ($row["id"] == $roomId) {
                $isValidId = true;
            }
        } 
        return $isValidId;
    }

    /**
     * Tente de supprimer la salle associée à l'id donné de la BDD
     * ainsi que les logiciels qui sont installés dans ladite salle
     * @param \PDO $pdo la connexion à la BDD
     * @param int $roomId L'id de la salle à supprimer de la BDD
     * @return bool vrai ssi la salle a bien été supprimée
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
}