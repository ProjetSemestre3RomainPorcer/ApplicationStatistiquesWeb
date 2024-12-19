<?php
namespace controllers;

use yasmf\View;

/**
 * Contrôleur gérant la page des mentions légales.
 * 
 * @autor Groupe S3
 */
class MentionsLegalesController {

    /**
     * Action par défaut pour afficher la page.
     *
     * @return View la vue par défaut avec les mentions légales
     */
    public function index(): View {
        session_start();
        
        return new View("views/mentionsLegales");
    }
}