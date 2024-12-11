<?php
namespace application;

use controllers\ErreurController;
use controllers\HomeController;
use controllers\AuthentificationController;
use services\ComptesServices;
use yasmf\ComponentFactory;
use yasmf\NoControllerAvailableForNameException;
use yasmf\NoServiceAvailableForNameException;

/**
 * la factory pour instancier les contrôleurs.
 * 
 * @autor Groupe S3
 */
class DefaultComponentFactory implements ComponentFactory {
    // TODO implémenter le modèle
    private ?ComptesServices $comptesService = null;

    /**
     * @param string $controller_name le nom du contrôleur à instancier
     * @return mixed le contrôleur créé
     * @throws NoControllerAvailableForNameException si aucun contrôleur
     *         n'a été trouvé
     */
    public function buildControllerByName(string $controller_name): mixed {
        return match ($controller_name) {
            "Home" => $this->buildHomeController(),
            "Authentification" => $this->buildAuthentificationController(),
            "Erreur" => $this->buildErreurController(),
            default => throw new NoControllerAvailableForNameException($controller_name)
        };
    }

    /**
     * @param string $service_name le nom du service
     * @return mixed le service créé
     * @throws NoServiceAvailableForNameException si le service est
     *         introuvable
     */
    public function buildServiceByName(string $service_name): mixed {
        return match($service_name) {
            "Comptes" => $this->buildComptesServices(),
            default => throw new NoServiceAvailableForNameException($service_name)
        };
    }

    /**
     * @return ComptesServices
     */
    private function buildComptesServices(): ComptesServices {
        if ($this->comptesService == null) {
            $this->comptesService = new ComptesServices();
        }
        return $this->comptesService;
    }

    /** @return HomeController le contrôleur de la page d'accueil */
    private function buildHomeController(): HomeController {
        return new HomeController();
    }

    /** @return HomeController le contrôleur de la page d'accueil */
    private function buildErreurController(): ErreurController {
        return new ErreurController();
    }

    
    private function buildAuthentificationController(): AuthentificationController {
        return new AuthentificationController($this->buildServiceByName("Comptes"));
    }
}