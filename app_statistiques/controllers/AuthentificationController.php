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

    public function __construct(ComptesServices $comptesServices) {
        $this->comptesServices = $comptesServices;
    }

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index($pdo): View {
        session_start();
        try {
            $login = HttpHelper::getParam("login");
            $password = HttpHelper::getParam("password");

            if ($login != null && $password != null) {
                $isLogged = $this->comptesServices->authentification($pdo, $login, $password);
                if ($isLogged) {
                    $_SESSION["login"] = $login;
                    
                    $userData = $this->comptesServices->getUserInformations($pdo, $login);

                    $_SESSION["name"] = $userData["nom"];
                    $_SESSION["surname"] = $userData["prenom"];
                    $_SESSION["role"] = $userData["nomRole"];

                    $view = new View("views/home");
                } else {
                    $view = new View("views/pageConnexion");
                    $view->setVar('login', $login);
                }
            } else {
                $view = new View(relativePath: "views/pageConnexion");
                $view->setVar('login', $login);
            }

            return $view;
        } catch (PDOException $e) {
            throw new PDOException($e->getMessage());
        }
    }

    public function deconnexion($pdo): View {
        $view = new View("views/deconnexion");
        return $view;
    }
}