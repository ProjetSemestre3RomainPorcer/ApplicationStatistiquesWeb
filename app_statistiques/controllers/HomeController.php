<?php
namespace controllers;

use yasmf\View;


/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class HomeController {

    /**
     * Action par défaut pour afficher la page.
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index($pdo = null): View {
        // Vérifie si la BDD est connecté
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Serveur indisponible");
            return $view;
        }
        session_start();
        if (!isset($_SESSION["name"])) {
            header("Location: index.php?controller=Authentification");
            exit;
        }
        return new View("views/home");
    }
}