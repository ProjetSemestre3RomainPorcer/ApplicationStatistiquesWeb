<?php
namespace controllers;

use application\DefaultComponentFactory;
use ZipArchive;
use PDO;
use services\DownloadService;
use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class DownloadController {

    private DownloadService $downloadService;

    /**
     * Créé un nouveau contrôleur de téléchargement
     */
    public function __construct(DownloadService $downloadService) {
        $this->downloadService = $downloadService;
    }

    /**
     * Action d'exportation des données.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index(PDO $pdo = null): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        /* Récupération du contenu des fichiers */
        if ($pdo != null) {
            $reservations = $this->downloadService->getReservations($pdo);
            $activites = $this->downloadService->getActivites($pdo);
            $employes = $this->downloadService->getEmployes($pdo);
            $salles = $this->downloadService->getSalles($pdo);
        }

        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null || $reservations == null
            || $activites == null || $employes == null || $salles == null) {

            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        $date = date("d_m_y_H_i"); // récupération de la date

        /*
         * Création d'un dossier temporaire pour stocker les fichiers,
         * il contient l'ID de session pour éviter la concurrence
         */
        $sessionDir = "../export/" . session_id();
        mkdir("../export");
        mkdir($sessionDir);
    
        /* Création du zip */
        $zip = new ZipArchive();
        $zipFile = $sessionDir . "/export_" . $date . ".zip";

        /* Noms des fichiers */
        $fichierReservations = 'reservations ' .$date. '.csv';
        $fichierSalles = 'salles ' .$date. '.csv';
        $fichierEmployes = 'employes ' .$date. '.csv';
        $fichierActivites = 'activites ' .$date. '.csv';
        
        if ($zip->open($zipFile, ZipArchive::CREATE) === TRUE) {
            /* Création et ajout des fichiers de données au zip */
            $zip->addFromString($fichierReservations, $reservations);
            $zip->addFromString($fichierSalles, $salles);
            $zip->addFromString($fichierEmployes, $employes);
            $zip->addFromString($fichierActivites, $activites);
            $zip->close();
        }
    
        /* Envoi du fichier à l'utilisateur */
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="'
               . basename($zipFile) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($zipFile));
        readfile($zipFile);
    
        /* Nettoyage des fichiers temporaires */
        unlink($zipFile);
        rmdir($sessionDir);

        /* Récupération de la vue de la page d'accueil */
        $vue = (new HomeController(
                    (new DefaultComponentFactory())
                    ->buildControllerByName("Home")))->index();
                    
        return $vue;
    }
}