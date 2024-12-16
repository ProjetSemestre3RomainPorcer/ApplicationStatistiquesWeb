<?php
namespace controllers;

use PDO;
use services\ReservationsService;
use yasmf\HttpHelper;
use yasmf\View;


/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class HomeController {

    private ReservationsService $reservationsService;

    /**
     * Créé un nouveau contrôleur par défaut présentant la page
     * d'accueil.
     */
    public function __construct(ReservationsService $reservationsService) {
        $this->reservationsService = $reservationsService;
    }

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index($pdo = null): View {
        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        session_start();
        if (!isset($_SESSION["id"])) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        // TODO récupérer l'id
        $idUtilisateur = 5; // STUB

        $vue = new View("views/home");

        /* Récupération des réservations futures de l'utilisateur */
        $vue->setVar("recherche",
                     $this->reservationsService->getReservationsFutures($pdo,
                                                                $idUtilisateur));

        return $vue;
    }
}