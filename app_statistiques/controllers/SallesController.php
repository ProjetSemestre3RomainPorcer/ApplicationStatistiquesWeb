<?php
namespace controllers;

use yasmf\View;

/**
 * Contrôleur gérant la gestion des salles : consultation,
 * modification et suppression.
 * 
 * @autor Groupe S3
 */
class SallesController {

    /**
     * Action par défaut pour afficher la consultation des salles.
     *
     * @return View la vue avec la consultation des salles
     */
    public function index(): View {
        session_start();
        
        // TODO
        return new View("views/mentionsLegales"); // STUB
    }
}