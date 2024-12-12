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
    public function index(PDO $pdo): View {
        // TODO vérification admin

        $vue = new View("views/gestionComptes/consultationUtilisateurs");

        $employeeName = HttpHelper::getParam('employeeName') ?: "";
        $employeeSurname = HttpHelper::getParam('employeeSurname') ?: "";

        /* Récupération des comptes */
        $comptes
        = $this->comptesService->getComptes($pdo, $employeeName, $employeeSurname);
        $vue->setVar("comptes", $comptes);
        
        // FIXME en cas de null : page d'erreur

        if ($comptes == null) {
            // TODO: rediriger vers page d'erreur (code d'erreur 500)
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
    
    public function deleteUser($pdo) {
        /* Suppression d'un utilisateur */
        $isOk = $this->comptesService->deleteComptes($pdo);
        
        if (!$isOk) {
            // TODO: rediriger vers page d'erreur (code d'erreur 500)
        }

        /* Renvoi de la vue initiale */
        return $this->index($pdo);
    }
}