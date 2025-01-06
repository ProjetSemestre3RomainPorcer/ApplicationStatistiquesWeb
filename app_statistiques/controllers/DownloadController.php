<?php
namespace controllers;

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
     * Action par défaut pour afficher la page.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index(PDO $pdo = null): View {
        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        $vue = new View("views/download");
        $vue->setVar("reservations", $this->downloadService->getReservations($pdo));
        $vue->setVar("activites", $this->downloadService->getActivites($pdo));
        $vue->setVar("employes", $this->downloadService->getEmployes($pdo));
        $vue->setVar("salles", $this->downloadService->getSalles($pdo));

        return $vue;
    }
}