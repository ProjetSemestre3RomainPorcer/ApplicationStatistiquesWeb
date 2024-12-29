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
     *         identifiant et leur nom, ou null si une erreur est survenue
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
                $typesMateriel[] = $type;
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
            $stmt = $pdo->prepare("SELECT id, nom
                                   FROM Logiciel
                                   ORDER BY nom");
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
}