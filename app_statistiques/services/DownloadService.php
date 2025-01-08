<?php
namespace services;

use PDO;
use PDOException;
use ZipArchive;

/**
 * Contient les traitements liés au téléchargement des données en CSV.
 * 
 * @author Groupe S3
 */
class DownloadService {

    /**
     * Génère une archive .zip contenant les 4 fichiers exportés.
     * L'archive est créée dans un dossier temporaire propre à la
     * session de l'utilisateur en cours.
     * 
     * @param string $reservations contenu du fichier de réservations
     * @param string $salles contenu du fichier de salles
     * @param string $employes contenu du fichier d'employés
     * @param string $activites contenu du fichier d'activités
     * @return string chemin de l'archive créée ou null en cas d'erreur
     */
    public function genererZipDonnees(string $reservations, string $salles,
                                      string $employes, string $activites): ?string {

        $date = date("d_m_y_H_i"); // récupération de la date

        /*
         * Création d'un dossier temporaire pour stocker les fichiers,
         * il contient l'ID de session pour éviter la concurrence
         */
        $sessionDir = "../export/" . session_id();
        if (!file_exists('../export')) {
            mkdir("../export");
        }
        mkdir($sessionDir);
    
        /* Création du zip */
        $zip = new ZipArchive();
        $zipFile = $sessionDir . "/export_$date.zip";

        /* Noms des fichiers */
        $fichierReservations = "reservations $date.csv";
        $fichierSalles = "salles $date.csv";
        $fichierEmployes = "employes $date.csv";
        $fichierActivites = "activites $date.csv";
        
        $hasErreur = false; // pour contrôle d'initialisation
        if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
            /* Création et ajout des fichiers de données au zip */
            $zip->addFromString($fichierReservations, $reservations);
            $zip->addFromString($fichierSalles, $salles);
            $zip->addFromString($fichierEmployes, $employes);
            $zip->addFromString($fichierActivites, $activites);
            $zip->close();
        } else {
            $hasErreur = true;
        }

        return $hasErreur ? null : $zipFile;
    }

    /**
     * Récupère les réservations sous la forme de
     * la chaine à écrire dans le fichier
     * @param PDO $pdo l'objet pdo
     * @return string les réservations formatées ou null en cas d'erreur
     */
    public function getReservations(PDO $pdo): ?string {
        $sql = "SELECT Reservation.id, Salle.id as idSalle, employe.id AS idEmploye,
                       Activite.id idActivite, DATE_FORMAT(Reservation.date, '%d/%m/%Y') as date,
                       TIME_FORMAT(heureDebut, '%Hh%i') as heureDebut,
                       TIME_FORMAT(heureFin, '%Hh%i') as heureFin, 
                       detail, intervenant.prenom as pIntervenant,
                       intervenant.nom as nIntervenant, intervenant.telephone, organisme
                FROM Reservation
                INNER JOIN Salle
                ON idSalle = Salle.id
                INNER JOIN Personne employe
                ON idEmploye = employe.id
                INNER JOIN Activite
                ON idActivite = Activite.id
                LEFT OUTER JOIN Personne intervenant
                ON idIntervenant = intervenant.id
                ORDER BY id";

        try {
            $stmt = $pdo->query($sql);

            $chaine = "Ident;salle;employe;activite;date;heureedebut;heurefin;;;;;\r\n";
            while ($reservation = $stmt->fetch()) {
                $chaine .=  $reservation["id"].';'
                           .$reservation["idSalle"].';'
                           .$reservation["idEmploye"].';'
                           .$reservation["idActivite"].';'
                           .$reservation["date"].';'
                           .$reservation["heureDebut"].';'
                           .$reservation["heureFin"].';';
                if ($reservation["organisme"] != NULL) {
                    $chaine .=  $reservation["organisme"].';'
                               .$reservation["nIntervenant"].';'
                               .$reservation["pIntervenant"].';'
                               .$reservation["telephone"].';'
                               .$reservation["detail"];
                } else {
                    $chaine .=  $reservation["detail"].';'
                               .$reservation["nIntervenant"].';'
                               .$reservation["pIntervenant"].';'
                               .$reservation["telephone"].';';
                }
                $chaine .= "\r\n";
            }
            return $chaine;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Récupère les activités sous la forme de
     * la chaine à écrire dans le fichier
     * @param PDO $pdo l'objet pdo
     * @return string les activités formatées ou null en cas d'erreur
     */
    public function getActivites(PDO $pdo): ?string {
        $sql = "SELECT id, nomActivite
                FROM Activite
                ORDER BY id";

        try {
            $stmt = $pdo->query($sql);

            $chaine = "Ident;Activité\r\n";
            while ($activite = $stmt->fetch()) {
                $chaine .= $activite['id'].';'.$activite['nomActivite']."\r\n";
            }
            return $chaine;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Récupère les employés sous la forme de
     * la chaine à écrire dans le fichier
     * @param PDO $pdo l'objet pdo
     * @return string les employés formatées ou null en cas d'erreur
     */
    public function getEmployes(PDO $pdo): ?string {
        $sql = "SELECT id, nom, prenom, telephone 
                FROM Personne 
                WHERE estExterne=0
                ORDER BY id";

        try {
            $stmt = $pdo->query($sql);

            $chaine = "Ident;Nom;Prenom;Telephone\r\n";
            while ($employe = $stmt->fetch()) {
                $chaine .=  $employe['id'].';'
                           .$employe['nom'].';'
                           .$employe['prenom'].';'
                           .$employe['telephone']."\r\n";
            }
            return $chaine;
        } catch (PDOException $e) {
            return null;
        }
    }

    /**
     * Récupère les salles sous la forme de
     * la chaine à écrire dans le fichier
     * @param PDO $pdo l'objet pdo
     * @return string les salles formatées ou null en cas d'erreur
     */
    public function getSalles(PDO $pdo): ?string {
        $sql = "SELECT Salle.id, Salle.nom, capacite, 
                       IF(videoProjecteur=1, 'oui', 'non') as videoproj, 
                       IF(ecranXXL=1, 'oui', 'non') as ecranXXL, 
                       nbOrdinateurs, TypeMateriel.nom as type, 
                       GROUP_CONCAT(Logiciel.nom ORDER BY Logiciel.nom SEPARATOR ', ') 
                       AS logiciels, 
                       IF(imprimante=1, 'oui', 'non') as imprimante
                FROM Salle
                LEFT OUTER JOIN TypeMateriel
                ON idTypeMateriel = TypeMateriel.id
                LEFT OUTER JOIN DetenirLogiciel
                ON DetenirLogiciel.idSalle = Salle.id
                LEFT OUTER JOIN Logiciel
                ON Logiciel.id = DetenirLogiciel.idLogiciel
                GROUP BY Salle.id, Salle.nom, capacite, videoProjecteur,
                          ecranXXL, nbOrdinateurs, imprimante, type
                ORDER BY Salle.id";

        try {
            $stmt = $pdo->query($sql);

            $chaine = "Ident;Nom;Capacite;videoproj;ecranXXL;ordinateur;type;logiciels;imprimante\r\n";
            while ($salle = $stmt->fetch()) {

                $chaine .=  $salle['id'].';'
                           .$salle['nom'].';'
                           .$salle['capacite'].';'
                           .$salle['videoproj'].';'
                           .$salle['ecranXXL'].';';
                if (($salle['nbOrdinateurs'] != null && $salle['nbOrdinateurs'] > 0)
                    || $salle['type'] != null 
                    || $salle['logiciels'] != null
                    || ($salle['imprimante'] != null && $salle['imprimante'] != 'non') ) { // c'est une salle informatique
                    
                    $chaine .= ($salle['nbOrdinateurs'] !== null 
                                    ? ($salle['nbOrdinateurs'] > 0 ? $salle['nbOrdinateurs'] : 1) 
                                    : '').';'
                              .($salle['type'] != null ? $salle['type'] : 'non').';'
                              .($salle['logiciels'] != null ? $salle['logiciels'] : 'non').';'
                              .($salle['imprimante'] != null ? $salle['imprimante'] : 'non');
                } else {
                    $chaine .= ";;;";
                }

                $chaine .= "\r\n";
            }
            return $chaine;
        } catch (PDOException $e) {
            return null;
        }
    }
}