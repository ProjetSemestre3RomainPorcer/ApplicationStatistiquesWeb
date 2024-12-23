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
        *            salle (0 par défaut)
     * @param string $typeMateriel l'identifiant du type de matériel
     *               que la salle doit contenir
     * @param array $logicielsInstalles les identifiants des
     *                 logiciels que la salle doit contenir
     * @param bool $hasImprimante si la salle doit avoir une imprimante
     *             ou non, ou null si indifférent (null par défaut)
     * @return PDOStatement les salles de l'application ou null en cas
     *         d'erreur de la base de données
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

        /* Récupération des conditions possibles */
        $conditions = [];
        if ($identifiant != "") {
            $conditions[] = "Salle.nom LIKE :identifiant";
        }
        if ($capaciteMinimale != 0) {
            $conditions[] = "capacite >= :capacite";
        }
        if ($hasVideoProjecteur !== null) {
            $conditions[] = "videoProjecteur = :videoProjecteur";
        }
        if ($hasEcranXXL !== null) {
            $conditions[] = "ecranXXL = :ecranXXL";
        }
        if ($nbOrdinateurs != 0) {
            $conditions[] = "nbOrdinateurs >= :nbOrdinateurs";
        }
        if ($typeMateriel != "") {
            $conditions[] = "TypeMateriel.nom LIKE :typeMateriel";
        }
        if (count($logicielsInstalles) > 0) {
            $conditions[] = "Logiciel.nom IN :logicielsInstalles";
        }
        if ($hasImprimante !== null) {
            $conditions[] = "imprimante = :hasImprimante";
        }

        // traitement des possibles conditions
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
            if ($identifiant != "") {
                $identifiant = "%" . $identifiant . "%";
                $stmt->bindParam("identifiant", $identifiant);
            }
            if ($capaciteMinimale != 0) {
                $stmt->bindParam("capacite", $capaciteMinimale);
            }
            if ($hasVideoProjecteur !== null) {
                $hasVideoProjecteur = $hasVideoProjecteur ? '1' : '0';
                $stmt->bindParam("videoProjecteur", $hasVideoProjecteur);
            }
            if ($hasEcranXXL !== null) {
                $hasEcranXXL = $hasEcranXXL ? '1' : '0';
                $stmt->bindParam("ecranXXL", $hasEcranXXL);
            }
            if ($nbOrdinateurs != 0) {
                $stmt->bindParam("nbOrdinateurs", $nbOrdinateurs);
            }
            if ($typeMateriel != "") {
                $typeMateriel = "%" . $typeMateriel . "%";
                $stmt->bindParam("typeMateriel", $typeMateriel);
            }
            if (count($logicielsInstalles) > 0) {
                $logicielsInstalles
                = "'" . implode("', '", $logicielsInstalles) . "'";

                $stmt->bindParam("logicielsInstalles", $logicielsInstalles);
            }
            if ($hasImprimante !== null) {
                $hasImprimante = $hasImprimante ? '1' : '0';
                $stmt->bindParam("hasImprimante", $hasImprimante);
            }

            $stmt->execute();

            return $stmt;
        } catch (PDOException $pbExecution) {
            return null;
        }
    }

    /**
     * Récupère les types de matériel possibles pour une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return array la liste des types avec leur identifiant et
     *         leur nom, ou null si une erreur est survenue
     */
    public function getTypesMateriel(PDO $pdo): array {
        $typesMateriel = [];

        try {
            $stmt = $pdo->prepare("SELECT * FROM TypeMateriel");
            $stmt->execute();

            /* Ajout des types de matériel à un tableau */
            while ($type = $stmt->fetch()) {
                $typesMateriel[] = $type;
            }
        } catch (PDOException $pbExecution) {
            $typesMateriel = null;
        }

        return $typesMateriel; // renvoie la liste, ou null en cas d'erreur
    }
}