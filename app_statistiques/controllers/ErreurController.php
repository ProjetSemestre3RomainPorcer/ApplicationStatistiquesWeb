<?php
namespace controllers;

use yasmf\View;


/**
 * Contrôleur par défaut gérant les types d'erreurs.
 * 
 * @autor Groupe S3
 */
class ErreurController {

    /**
     * Gère une erreur générique
     * @return View la vue pour l'erreur associée
     */
    public function index(): View {
        $view = new View("views/erreur");
        return $view;
    }
}