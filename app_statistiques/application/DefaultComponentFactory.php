<?php
namespace application;

use controllers\HomeController;
use controllers\ComptesController;
use controllers\AuthentificationController;
use controllers\ComptesController;
use controllers\MentionsLegalesController;

use services\ComptesService;
use services\ReservationsService;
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

    private ?ReservationsService $reservationsService = null;
    private ?ComptesService $comptesService = null;

    /**
     * @param string $controller_name le nom du contrôleur à instancier
     * @return mixed le contrôleur créé
     * @throws NoControllerAvailableForNameException si aucun contrôleur
     *         n'a été trouvé
     */
    public function buildControllerByName(string $controller_name): mixed {
        return match ($controller_name) {
            "Home" => $this->buildHomeController(),
            "Comptes" => $this->buildComptesController(),
            "Authentification" => $this->buildAuthentificationController(),
            "Comptes" => $this->buildComptesController(),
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

            "Reservations" => $this->buildReservationsService(),
            "Comptes" => $this->buildComptesService(),
            default => throw new NoServiceAvailableForNameException($service_name)
        };
    }


    /**
     * @return ReservationsService service contenant les traitements
     *         des réservations
     */
    private function buildReservationsService(): ReservationsService {
        if ($this->reservationsService == null) {
            $this->reservationsService = new ReservationsService();
        }
        return $this->reservationsService;
    }

    /**
     * @return ComptesService service contenant les traitements
     *         des comptes utilisateurs
     */
    private function buildComptesService(): ComptesService {
        if ($this->comptesService == null) {
            $this->comptesService = new ComptesService();
        }
        return $this->comptesService;
    }

    /** @return HomeController le contrôleur de la page d'accueil */
    private function buildHomeController(): HomeController {
        return new HomeController($this->buildReservationsService());
    }

    /** @return ComptesController le contrôleur de gestion des comptes */
    private function buildComptesController(): ComptesController {
        return new ComptesController($this->buildComptesService());
    }

    /** 
     * @return ComptesController le contrôleur de la page 
     * de création d'utilisateur 
     */
    private function buildComptesController(): ComptesController {
        return new ComptesController($this->buildComptesService());
    }

    /**
     * @return AuthentificationController contrôleur pour la gestion
     *         d'authentification
     */
    private function buildAuthentificationController(): AuthentificationController {
        return new AuthentificationController($this->buildServiceByName("Comptes"));
    }

    /**
     * @return MentionsLegalesController le contrôleur de la page des
     *         mentions légales
     */
    private function buildMentionsLegalesController(): MentionsLegalesController {
        return new MentionsLegalesController();
    }
}