<?php
namespace controllers;

use PDO;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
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
        $pExiste = false;
        $uExiste = false;

        $pExiste = $this->comptesService->personneExiste($pdo, $nom, $prenom);
        $uExiste = $this->comptesService->utilisateurExiste($pdo, $login);

        /* Vérification des champsInvalides */
        $champsInvalides = [];
        $champsVides = [];
        if ($pExiste) {
            $champsInvalides["homonymes"] = "homonyme";
        }
        if ($nom == "") {
            $champsVides["nom"] = "nom";
        }
        if ($prenom == "") {
            $champsVides["prenom"] = "prénom";
        }
        if ($telephone != null && !preg_match('/^([0-9]{4}|[0-9]{10})$/', $telephone)) {
            $champsVides["telephone"] = "téléphone";
        }
        if ($login == "") {
            $champsVides["identifiant"] = "identifiant";
        }
        if ($pwd == "") {
            $champsVides["mdp"] = "mot de passe";
        }
        if ($uExiste) {
            $champsInvalides["idSimilaire"] = "identifiant similaire";
        }

        /* Message renvoyé après le clic sur le bouton créer */
        $message ="";

        if (!$pExiste && !$uExiste && $nom != "" && $prenom != "" && $login != "" 
            && $pwd != "" && $role != "" 
            && ($telephone == null || preg_match('/^([0-9]{4}|[0-9]{10})$/', $telephone))) {
            
            $isUserCree = $this->comptesService->creerUtilisateur($pdo, $login,
                                                            $pwd, $role, $nom, 
                                                            $prenom, $telephone);
            

        } elseif (HttpHelper::getParam("creation") != "creationLancee") {
            $isUserCree = NULL;
        } else {
            if (count($champsVides) != 0) {
                $message = "Les champs suivants sont incomplets ou incorrects: " 
                           . implode(", ", $champsVides) . ". ";
            }
            if ($pExiste || $uExiste) {
                $message .= "Un " . implode(" et ", $champsInvalides) . " existe déjà.";
            }
        }

        if ($isUserCree) {
            $message = "La création de l'utilisateur à réussie";
        }
        
        /* Récupère tous les rôles */
        $roles = $this->comptesService->getRolesUtilisateur($pdo);


        $view->setVar("champsVides", $champsVides);
        $view->setVar("champsInvalides", $champsInvalides);
        $view->setVar("roles", $roles);
        $view->setVar("message", $message);
        $view->setVar("isUserCree", $isUserCree);
        return $view;
    }

}