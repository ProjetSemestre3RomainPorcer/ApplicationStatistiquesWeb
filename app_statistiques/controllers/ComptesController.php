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
     * @param ComptesService $comptesService le modèle associé au controleur 
     */
    public function __construct(ComptesService $comptesService) {
        $this->comptesService = $comptesService;
    }

    /**
     * Action par défaut pour afficher la page.
     * @param PDO $pdo la connexion à la BDD
     * @return View la vue de la création d'un utilisateur
     */
    public function creer(PDO $pdo): View {
        $view = new View("views/gestionComptes/creationUtilisateur");

        /* Récupération des paramètres HTTP */
        $nom = htmlentities(HttpHelper::getParam("name"),ENT_QUOTES) 
                     ?: "";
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
        
        /* Création des variables avec des valeurs par défaut */
        $isUserCree = false;
        $pExiste = false;
        $uExiste = false;

        /* Vérification de l'existance d'un utilisateur et d'une personne
         * ayant les mêmes paramètres d'enregistré dans la BDD  */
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
            
            // Cas où tous les champs sont valides => création de l'utilisateur
            
            $isUserCree = $this->comptesService->creerUtilisateur($pdo, $login,
                                                            $pwd, $role, $nom, 
                                                            $prenom, $telephone);
            

        } elseif (HttpHelper::getParam("creation") != "creationLancee") {
            $isUserCree = NULL; //  Cas où on lance la page pour la 1ère fois
        } else {
            if (count($champsVides) != 0) { // Cas ou il y a des champs vides
                $message = "Les champs suivants sont incomplets ou incorrects: " 
                           . implode(", ", $champsVides) . ". ";
            }
            if ($pExiste || $uExiste) { // Cas où un utilisateur / une personne existe déjà
                $message .= "Un " . implode(" et ", $champsInvalides) . " existe déjà.";
            }
        }

        if ($isUserCree) { // Cas nominal => Succès de la création
            $message = "La création de l'utilisateur à réussie";
        }
        
        /* Récupère tous les rôles */
        $roles = $this->comptesService->getRolesUtilisateur($pdo);

        /* Mise à jour des champs de la vue */
        $view->setVar("champsVides", $champsVides);
        $view->setVar("champsInvalides", $champsInvalides);
        $view->setVar("roles", $roles);
        $view->setVar("message", $message);
        $view->setVar("isUserCree", $isUserCree);
        return $view;
    }

}