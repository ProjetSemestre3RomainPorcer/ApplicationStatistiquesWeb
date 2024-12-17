<?php
namespace application;

use controllers\HomeController;
use controllers\MentionsLegalesController;
use services\UsersService;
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
    // private ?UsersService $usersService = null;

    /**
     * @param string $controller_name le nom du contrôleur à instancier
     * @return mixed le contrôleur créé
     * @throws NoControllerAvailableForNameException si aucun contrôleur
     *         n'a été trouvé
     */
    public function buildControllerByName(string $controller_name): mixed {
        return match ($controller_name) {
            "Home" => $this->buildHomeController(),
            "MentionsLegales" => $this->buildMentionsLegalesController(),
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
            // "Users" => $this->buildUsersService(), TODO
            default => throw new NoServiceAvailableForNameException($service_name)
        };
    }

    /** @return HomeController le contrôleur de la page d'accueil */
    private function buildHomeController(): HomeController {
        return new HomeController();
    }

    /**
     * @return MentionsLegalesController le contrôleur de la page des
     *         mentions légales
     */
    private function buildMentionsLegalesController(): MentionsLegalesController {
        return new MentionsLegalesController();
    }
}