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
     * Action par défaut pour afficher la page de connexion.
     *
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index($pdo = null): View {
        
        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de donnée injoignable");
            return $view;
        }

        session_start();

        /* Redirection si l'utilisateur est déjà authentifié */
        if (isset($_SESSION["login"])) {
            return new View("views/home");
        }

        $login = HttpHelper::getParam("login");
        $password = HttpHelper::getParam("password");

        if ($login != null || $password != null) { // tentative de connexion
            try {
                // Vérification des informations de connexion
                $isLogged = $this->comptesServices
                                 ->authentification($pdo, $login, $password);

                if ($isLogged) { // identifiants corrects                    
                    $userData = $this->comptesServices
                                     ->getUserInformations($pdo, $login);

                    // Variables de session
                    $_SESSION["login"] = $login;
                    $_SESSION["name"] = $userData["nom"];
                    $_SESSION["surname"] = $userData["prenom"];
                    $_SESSION["role"] = $userData["nomRole"];

                    $view = new View("views/home");
                } else { // identifiants incorrects
                    $view = new View("views/connexion");
                    $view->setVar('login', $login);
                    $view->setVar('erreur',
                                  "Identifiant et/ou mot de passe incorrects");
                }
            } catch (PDOException $e) {
                $view = new View("views/erreur");
                $view->setVar("codeErreur", "500");
                $view->setVar("nomErreur", "Connexion interrompue");
            }
        } else { // premier affichage de la page
            $view = new View(relativePath: "views/connexion");
            $view->setVar('login', $login);
        }

        return $view;
    }

    /**
     * Déconnecte l'utilisateur.
     * 
     * @param mixed $pdo l'objet pdo
     * @return View la vue à générer
     */
    public function deconnexion($pdo = null): View {

        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Serveur indisponible");
        } else {
            $view = new View("views/deconnexion"); // déconnexion
        }

        return $view;
    }
}