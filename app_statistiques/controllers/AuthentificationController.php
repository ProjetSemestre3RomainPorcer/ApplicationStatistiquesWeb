<?php
namespace controllers;

use PDOException;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class AuthentificationController {

    private ComptesService $comptesService;

    /**
     * Créé un nouveau contrôleur gérant l'authentification des
     * utilisateurs.
     * @param ComptesService $comptesService le modèle
     */
    public function __construct(ComptesService $comptesService) {
        $this->comptesService = $comptesService;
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
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        session_start();

        /* Redirection si l'utilisateur est déjà authentifié */
        if (self::isUserLoggedIn()) {
            header("Location: index.php?controller=Home");
            exit();
        }

        $login = HttpHelper::getParam("login");
        $password = HttpHelper::getParam("password");

        if ($login != null || $password != null) { // tentative de connexion
            try {
                // Vérification des informations de connexion
                $userData = $this->comptesService
                                 ->authentification($pdo, $login, $password);

                if ($userData) { // identifiants corrects
                    // Variables de session
                    $_SESSION["id"] = $userData["id"];
                    $_SESSION["surname"] = $userData["nom"];
                    $_SESSION["name"] = $userData["prenom"];
                    $_SESSION["role"] = $userData["nomRole"];

                    header("Location: index.php?controller=Home");
                    exit();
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
            $view->setVar("nomErreur", "Base de données innaccessible");
        } else {
            $view = new View("views/deconnexion"); // déconnexion
        }

        return $view;
    }

    /**
     * Vérifie que l'utilisateur est connecté.
     * Un utilisateur est considéré connecté lorsque les variables
     * de session ont été initialisées.
     * 
     * @return bool true si l'utilisateur est connecté, false sinon
     */
    public static function isUserLoggedIn(): bool {
        session_start();

        return isset($_SESSION["id"]);
    }

    /**
     * Vérifie que l'utilisateur a les permissions administrateur.
     * Bien sûr, il n'a pas ces permissions s'il n'est pas connecté.
     * 
     * @return bool true si l'utilisateur est administrateur, false sinon
     */
    public static function isUserAdmin(): bool {
        session_start();

        return self::isUserLoggedIn() && $_SESSION["role"] == "ADMIN";
    }
}