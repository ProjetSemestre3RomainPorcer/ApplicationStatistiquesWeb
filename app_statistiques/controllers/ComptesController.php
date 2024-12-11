<?php
namespace controllers;

use yasmf\View;

/**
 * Contrôleur par défaut gérant la page d'accueil des utilisateurs
 * connectés.
 * 
 * @autor Groupe S3
 */
class ComptesController {

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue de la création d'un utilisateur
     */
    //TODO remplacer index par creer
    public function index(): View {
        return new View("views/gestionComptes/creationUtilisateur");
    }
}