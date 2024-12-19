<?php
namespace controllers;

use services\SallesService;
use yasmf\View;

/**
 * Contrôleur gérant la gestion des salles : consultation,
 * modification et suppression.
 * 
 * @autor Groupe S3
 */
class SallesController {

    private SallesService $sallesService;

    /**
     * Créé un nouveau contrôleur gérant les salles.
     * @param SallesService $sallesService le modèle associé
     */
    public function __construct(SallesService $sallesService) {
        $this->sallesService = $sallesService;
    }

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