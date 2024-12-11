<?php
namespace controllers;

use yasmf\View;

/**
 * Contrôleur par défaut gérant la page des mentions légales
 * 
 * @autor Groupe S3
 */
class MentionsLegalesController {

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue par défaut avec la page d'accueil
     */
    public function index(): View {
        return new View("views/mentionsLegales");
    }
}