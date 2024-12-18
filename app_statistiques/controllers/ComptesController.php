<?php
namespace controllers;

use PDO;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur gérant la consultation, l'ajout, la modification et
 * la suppression de comptes utilisateurs.
 * 
 * @autor Groupe S3
 */
class ComptesController {

    private ?ComptesService $comptesService;

    /**
     * Créé un nouveau contrôleur gérant les comptes utilisateurs.
     * @param ComptesService $comptesService le modèle associé au controleur 
     */
    public function __construct(ComptesService $comptesService) {
        $this->comptesService = $comptesService;
    }

    /**
     * Action par défaut pour afficher la page de consultation
     * des comptes utilisateurs.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de consultation
     */
    public function index(PDO $pdo = null): View {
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

        $vue = new View("views/gestionComptes/consultationUtilisateurs");

        $employeeName = HttpHelper::getParam('employeeName') ?: "";
        $employeeSurname = HttpHelper::getParam('employeeSurname') ?: "";

        /* Récupération des comptes */
        $comptes
        = $this->comptesService
               ->getComptes($pdo, $employeeName, $employeeSurname);
        $vue->setVar("comptes", $comptes);
        
        /* Affichage d'erreur en cas d'erreur dans l'exécution de la requête */
        if ($comptes == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Erreur interne à la base de données");
            return $view;
        }

        return $vue;
    }

    /**
     * Suppression des filtres de la consultation des utilisateurs.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la page de consultation des utilisateurs
     */
    public function viderFiltres(PDO $pdo): View {
        /* Suppression des filtres */
        $_POST["employeeName"] = null;
        $_POST["employeeSurname"] = null;

        /* Récupération de la vue */
        return $this->index($pdo);
    }

    /**
     * Action pour afficher la page de création.
     * 
     * @param PDO $pdo la connexion à la BDD
     * @return View la vue de la création d'un utilisateur
     */
    public function creer(PDO $pdo): View {
        $view = new View("views/gestionComptes/creationUtilisateur");

        /* Si le bouton annuler à été cliqué */
        if (HTTPHelper::getParam("cancel") != null) {
            /* Déclaration des variables nécessaires à l'affichage
             * de la vue */
            $isUserCree = NULL;
            $champsInvalides = [];
            $champsVides = [];
            $champsLongs = [];

            /* Récupération des rôles */
            $roles = $this->comptesService->getRolesUtilisateur($pdo);
            
            /* Mise à jour des champs de la vue */
            $view->setVar("champsVides", $champsVides);
            $view->setVar("champsLongs", $champsLongs);
            $view->setVar("champsInvalides", $champsInvalides);
            $view->setVar("roles", $roles);
            $view->setVar("isUserCree", $isUserCree);
            return $view;
        } // Le bouton annulé n'a pas été cliqué
            
        /* Récupération des paramètres HTTP */
        $nom = HttpHelper::getParam("name") ?: "";
        $prenom = HttpHelper::getParam("firstname") ?: "";
        $telephone = HttpHelper::getParam("phone") ?: null;
        $login = HttpHelper::getParam("login") ?: "";
        $pwd = HttpHelper::getParam("password") ?: "";
        $role = HttpHelper::getParam("role") ?: "";
        
        /* Création des variables avec des valeurs par défaut */
        $isUserCree = false;
        $pExiste = false;
        $uExiste = false;

        /* Vérification de l'existance d'un utilisateur et d'une personne
         * ayant les mêmes paramètres d'enregistré dans la BDD  */
        $pExiste = $this->comptesService->personneExiste($pdo, $nom, $prenom);
        $uExiste = $this->comptesService->utilisateurExiste($pdo, $login);

        /* Vérification des champs de saisie */
        // Déclaration des variables
        $champsInvalides = [];
        $champsVides = [];
        $champsLongs = [];

        // Champs non saisis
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

        // Champs trop longs 
        if (strlen($nom) > 50) {
            $champsLongs["nom"] = "nom";
        }
        if (strlen($prenom) > 50) {
            $champsLongs["prenom"] = "prénom";
        }
        if (strlen($login) > 50) {
            $champsLongs["identifiant"] = "identifiant";
        }
        if (strlen($pwd) > 50) {
            $champsLongs["mdp"] = "mot de passe";
        }

        // Valeurs déjà existantes dans la BDD
        if ($pExiste) {
            $champsInvalides["homonymes"] = "homonyme";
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
            
        } else if (HttpHelper::getParam("creation") != "creationLancee") {
            $isUserCree = NULL; //  Cas où on lance la page pour la 1ère fois
        } else {
            // Cas ou il y a des champs vides
            if (count($champsVides) != 0) { 
                $message = "Les champs suivants sont incomplets ou incorrects: " 
                           . implode(", ", $champsVides) . ". ";
            }
            // Cas ou les valeurs saisies dans les champs sont trop grandes
            if (count($champsLongs) != 0) { 
                $message .= "Les valeurs saisies dans les champs suivant sont "
                         . "supérieurs à la taille maximale (50 caractères): " 
                           . implode(", ", $champsLongs) . ". ";
            }
            // Cas où un utilisateur / une personne existe déjà
            if ($pExiste || $uExiste) { 
                $message .= "Un " . implode(" et ", $champsInvalides) 
                          . " existe déjà. ";
            }
        }
        
        /* Récupère tous les rôles */
        $roles = $this->comptesService->getRolesUtilisateur($pdo); // TODO gerer les erreurs

        /* Mise à jour des champs de la vue */
        $view->setVar("champsVides", $champsVides);
        $view->setVar("champsLongs", $champsLongs);
        $view->setVar("champsInvalides", $champsInvalides);
        $view->setVar("roles", $roles);
        $view->setVar("message", $message);
        $view->setVar("isUserCree", $isUserCree);

        if ($isUserCree) { // Cas nominal => Succès de la création
            $message = "La création de l'utilisateur à réussie";
            $view->setVar("toastType", "success");
            $view->setVar("toastMessage", $message);
        }

        return $view;
    }
}