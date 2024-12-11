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
    //TODO remplacer index par creer
    public function index(PDO $pdo): View {
        $view = new View("views/gestionComptes/creationUtilisateur");

        $nom = HttpHelper::getParam("name") == NULL 
               ? "" 
               : HttpHelper::getParam("name");

        $prenom = HttpHelper::getParam("firstname") == NULL
                  ? ""
                  : HttpHelper::getParam("firstname");

        $telephone = HttpHelper::getParam("phone") == NULL 
                     ? null
                     : HttpHelper::getParam("phone");

        $login = HttpHelper::getParam("login") == NULL
                 ? ""
                 : HttpHelper::getParam("login");

        $pwd = HttpHelper::getParam("password") == NULL
               ? ""
               : HttpHelper::getParam("password");

        $role = HttpHelper::getParam("role") == NULL
                ? ""
                : HttpHelper::getParam("role");
        
        $isUserCree = false;
        if ($nom != "" && $prenom != "" && $login != "" && $pwd != "" 
            && $role != "") {
            $isUserCree = $this->comptesService->creerUtilisateur($pdo, $login,
                                                        $pwd, $role, $nom, $prenom,
                                                        $telephone);
        }

        $view->setVar("isUserCree",$isUserCree);
        return $view;
    }

}