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
     * Récupère les types de matériel possibles pour une salle.
     * 
     * @param PDO $pdo l'objet pdo lié à la base de données
     * @return array la liste des types de matériel avec leur identifiant et
     *         leur nom, ou null si une erreur est survenue
     */
    public function getTypesMateriel(PDO $pdo): array {
        $typeMateiel = [];

        try {
            $stmt = $pdo->prepare("SELECT id, nom FROM TypeMateriel");
            $stmt->execute();

            /* Ajout des types à un tableau */
            while ($type = $stmt->fetch()) {
                $typeMateiel[$type["id"]] = $type["nom"];
            }
        } catch (PDOException $pbExecution) {
            $typeMateiel = null;
        }        

        return $typeMateiel;
    }

    /**
     * Vérifie si le nom de la salle saisi est déjà utilisé dans la
     * base de données par une salle déjà enregistrée
     * @param \PDO $pdo la connexion à la BDD
     * @param string $roomName le nom à vérifier
     * @return bool vrai ssi le nom est déjà utilisé par une autre salle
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
     * @param int $nbComputer le nombre d'ordinateurs dans la salle
     * @param string $hasPrinter si la salle a une imprimante
     * @param string $materielSelectionne le type de matériel dans la salle
     * @param array $logicielSelectionnes les logiciels installés dans la salle
     * @return bool vrai ssi la salle est créée dans la BDD
     */
    public function createNewRoom(PDO $pdo, string $roomName, string $roomCapacity,string $hasProjector, 
                                  string $hasXXLScreen, int $nbComputer,string $hasPrinter,
                                 string $materielSelectionne, Array $logicielSelectionnes): bool {

        $projector = $hasProjector == "yes" ? 1 : ($hasProjector == "no" ? 0 : null);
        $xxlScreen = $hasXXLScreen == "yes" ? 1 : ($hasXXLScreen == "no" ? 0 : null);
        $printer = $hasPrinter == "yes" ? 1 : ($hasPrinter == "no" ? 0 : null);

        $sql = "INSERT INTO Salle(nom, capacite, videoProjecteur, ecranXXL, 
                nbOrdinateurs, imprimante, idTypeMateriel) 
                VALUES (:nom, :capacite, :projecteur, :ecranXXL, :nbComputer, 
                :imprimante, :idMateriel)";

        // try {
            $stmt = $pdo->prepare($sql);
            $stmt->bindParam("nom", $roomName); 
            $stmt->bindParam("capacite", $roomCapacity); 
            $stmt->bindParam("projecteur", $projector); 
            $stmt->bindParam("ecranXXL", $xxlScreen); 
            $stmt->bindParam("nbComputer", $nbComputer); 
            $stmt->bindParam("imprimante", $printer); 
            $stmt->bindParam("idMateriel", $materielSelectionne);
            $stmt->execute();

            $idSalle = $pdo->lastInsertId();

            foreach ($logicielSelectionnes as $idLogiciel) {
                $stmt = $pdo->prepare("INSERT INTO DetenirLogiciel(idLogiciel, idSalle)
                                       VALUES (:idLogiciel, :idSalle)");
                
                $stmt->bindParam("idLogiciel", $idLogiciel);
                $stmt->bindParam("idSalle", $idSalle);
                $stmt->execute();
            }

            return true;
        // } catch (PDOException $pbInsertion) {
        //     return false;
        // }
    }
}