<?php
namespace controllers;

use PDOException;
use services\ComptesServices;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class AuthentificationController {

    private ComptesServices $comptesServices;

    /**
     * Créé un nouveau contrôleur gérant l'authentification des
     * utilisateurs.
     * @param ComptesService $comptesService le modèle
     */
    public function __construct(ComptesServices $comptesServices) {
        $this->comptesServices = $comptesServices;
    }

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index($pdo = null): View {
        
        // Vérifie si la BDD est connecté
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de donnée injoignable");
            return $view;
        }

        session_start();

        if (isset($_SESSION["login"])) {
            $view = new View("views/home");
            return $view;
        }

        try {
            $login = HttpHelper::getParam("login");
            $password = HttpHelper::getParam("password");

            if ($login != null || $password != null) {
                $isLogged = $this->comptesServices->authentification($pdo, $login, $password);
                if ($isLogged) {
                    $_SESSION["login"] = $login;
                    
                    $userData = $this->comptesServices->getUserInformations($pdo, $login);

                    $_SESSION["name"] = $userData["nom"];
                    $_SESSION["surname"] = $userData["prenom"];
                    $_SESSION["role"] = $userData["nomRole"];

                    $view = new View("views/home");
                } else {
                    $view = new View("views/connexion");
                    $view->setVar('login', $login);
                    $view->setVar('erreur', value: "Identifiant ou mot de passe incorrects");
                }
            } else {
                $view = new View(relativePath: "views/connexion");
                $view->setVar('login', $login);
                // $view->setVar('erreur', value: "Identifiant ou mot de passe incorrects");
            }

            return $view;
        } catch (PDOException $e) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Connexion interrompue");
            return $view;
        }
    }

    /**
     * Effectue la déconnexion
     * @param mixed $pdo demandé par YASMF 
     * @return View la vue à générer
     */
    public function deconnexion($pdo = null): View {

        // Vérifie si la BDD est connecté
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Serveur indisponible");
            return $view;
        }
    
        $view = new View("views/deconnexion");
        return $view;
    }
}