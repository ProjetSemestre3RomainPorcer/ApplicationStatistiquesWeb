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
        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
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