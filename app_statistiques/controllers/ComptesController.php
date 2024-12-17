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

        $vue = new View(relativePath: "views/gestionComptes/consultationUtilisateurs");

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
     * TODO
     */
    public function deleteUser($pdo) {
        // TODO vérifier que l'utilisateur n'essaye pas de supprimer son propre compte

        if (!$this->comptesService->doesUserExists($pdo)) { // TODO gestion erreur BD
            // Utilisateur inexistant
            $vue = $this->index($pdo);
            $vue->setVar("toastType", "error"); // toast d'erreur
            $vue->setVar("toastMessage",
                         "L'utilisateur n'existe pas ou a déjà été "
                         . "supprimé.");

        } else if ($this->comptesService->hasReservation($pdo)) { // TODO gestion erreur BD
            // L'utilisateur a des réservations 
            $vue = $this->index($pdo);
            $vue->setVar("toastType", "error"); // toast d'erreur
            $vue->setVar("toastMessage",
                         "L'utilisateur ne peut pas être supprimé car il "
                         . "a des réservations à son nom.");

        } else { // utilisateur existant sans aucune réservation            
            /* Suppression d'un utilisateur */
            // TODO gestion erreur BD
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

        /* Renvoi de la vue initiale */
        return $vue;
    }
}
