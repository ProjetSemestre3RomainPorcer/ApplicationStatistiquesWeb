<?php
namespace controllers;

use PDO;
use PDOException;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

session_start();

/**
 * Contrôleur gérant la consultation, l'ajout, la modification et
 * la suppression de comptes utilisateurs.
 * 
 * @autor Groupe S3
 */
class ComptesController {

    private ComptesService $comptesService;

    /**
     * Créé un nouveau contrôleur gérant les comptes utilisateurs.
     * @param ComptesService $comptesService le modèle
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
     * Tente de supprimer un utilisateur de la base de données
     * @param mixed $pdo Le lien avec la base de donnée
     * @return View La vue à transmettre au routeur
     */
    public function deleteUser(PDO $pdo = null) {
        try {

            if ($pdo == null) {
                // Pas de liens avec la base de données

                $vue = new View("views/erreur");
                $vue->setVar("codeErreur", "503");
                $vue->setVar("nomErreur", "La base de données n'est pas joignable");
                return $vue;
            }

            // Récupération des données à exploiter
            // par le controller
            $doesUserDontExists = !$this->comptesService->doesUserExists($pdo);
            $hasReservation = $this->comptesService->hasReservation($pdo);

            if ($doesUserDontExists == null 
                || $hasReservation  == null) {
                // La base de données ne répond pas
                $vue = new View("views/erreur");
                $vue->setVar("codeErreur", "500");
                $vue->setVar("nomErreur", "La base de données ne répond pas");
            }

            if ($doesUserDontExists) { 
                // Utilisateur inexistant
                $vue = $this->index($pdo);
                $vue->setVar("toastType", "error"); // toast d'erreur
                $vue->setVar("toastMessage",
                             "L'utilisateur n'existe pas ou a déjà été "
                             . "supprimé.");
    
            } else if (HttpHelper::getParam(name: "userId") == $_SESSION["id"]) {
    
                // L'utilisateur connecté tente de supprimer son compte
                $vue = $this->index($pdo);
                $vue->setVar("toastType", "error"); // toast d'erreur
                $vue->setVar("toastMessage",
                             "Vous ne pouvez pas supprimer un utilisateur"
                            . " si vous êtes connecté au compte à supprimer !");
    
            } else if ($hasReservation) { 
                // L'utilisateur a des réservations 
                $vue = $this->index($pdo);
                $vue->setVar("toastType", "error"); // toast d'erreur
                $vue->setVar("toastMessage",
                             "L'utilisateur ne peut pas être supprimé car il "
                             . "a des réservations à son nom.");
    
            } else { // utilisateur existant sans aucune réservation            
                /* Suppression d'un utilisateur */
                $isOk = $this->comptesService->deleteComptes($pdo);
                
                $vue = $this->index($pdo);
                if ($isOk) {
                    $vue->setVar("toastType", "success");
                    $vue->setVar("toastMessage",
                                 "La suppression de l'utilisateur s'est effectuée "
                                 . "avec succès !");
                } else {
                    $vue->setVar("toastType", "error");
                    $vue->setVar("toastMessage",
                                 "La suppression a échouché, veuillez "
                                 . "réessayer plus tard.");
                }
            }
        } catch (PDOException $pbRecuperationUser) {
            $vue = new View("views/erreur");
            $vue->setVar("codeErreur", "500");
            $vue->setVar("nomErreur", "Accès aux données de la base de donnée compromis");
        }


        /* Renvoi de la vue initiale */
        return $vue;
    }
}
