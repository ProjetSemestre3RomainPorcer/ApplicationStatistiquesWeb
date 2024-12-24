<?php
namespace controllers;

use PDO;
use services\SallesService;
use yasmf\View;
use yasmf\HttpHelper;

/**
 * Contrôleur gérant la gestion des salles : consultation,
 * modification et suppression.
 * 
 * @autor Groupe S3
 */
class SallesController {

    private SallesService $sallesService;

    /**
     * Créé un nouveau contrôleur gérant les salles.
     * @param SallesService $sallesService le modèle associé
     */
    public function __construct(SallesService $sallesService) {
        $this->sallesService = $sallesService;
    }

    /**
     * Action pour modifier une salle.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de modification
     */
    public function edit(PDO $pdo = null): View {        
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
        /* Affichage d'erreur si utilisateur non administrateur */
        if (!AuthentificationController::isUserAdmin()) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "403");
            $view->setVar("nomErreur", "Permissions d'administrateur manquantes");
            return $view;
        }

        $view = new View("views/gestionSalles/modificationSalle");

        // TODO récupérer les paramètres

        // TODO modification de salle

        return $view;
    }
}