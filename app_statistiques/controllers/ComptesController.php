<?php
namespace controllers;

use PDO;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class ComptesController {

    private ?ComptesService $comptesService;

    /**
     * Crée un controleur par défaut
     */
    public function __construct(ComptesService $comptesService) {
        $this->comptesService = $comptesService;
    }

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue de la création d'un utilisateur
     */
    public function index(PDO $pdo): View {
        $view = new View("views/gestionComptes/creationUtilisateur");

        $nom = htmlentities(HttpHelper::getParam("name"),ENT_QUOTES) ?: "";

        $prenom = htmlentities(HttpHelper::getParam("firstname"),ENT_QUOTES)
                  ?: "";

        $telephone = htmlentities(HttpHelper::getParam("phone"),ENT_QUOTES)
                     ?: null;

        $login = htmlentities(HttpHelper::getParam("login"),ENT_QUOTES)
                 ?: "";

        $pwd = htmlentities(HttpHelper::getParam("password"),ENT_QUOTES)
               ?: "";

        $role = htmlentities(HttpHelper::getParam("role"),ENT_QUOTES)
                ?: "";
                
        $isUserCree = false;

        if ($nom != "" && $prenom != "" && $login != "" && $pwd != "" 
            && $role != "") {
            $isUserCree = $this->comptesService->creerUtilisateur($pdo, $login,
                                                        $pwd, $role, $nom, $prenom,
                                                        $telephone);
        } elseif (HttpHelper::getParam("creation") != "creationLancee") {
            $isUserCree = NULL;
        }

        $view->setVar("isUserCree",$isUserCree);
        return $view;
    }

}