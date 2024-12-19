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
     * @return PDOStatement les salles de l'application
     */
    public function getSalles(PDO $pdo,
        string $identifiant = "", int $capaciteMinimale = 0,
        bool $hasVideoProjecteur = null, bool $hasEcranXXL = null,
        int $nbOrdinateurs = 0, string $typeMateriel = "",
        array $logicielsInstalles = [], bool $hasImprimante = null): ?PDOStatement {

        // TODO
    }
}