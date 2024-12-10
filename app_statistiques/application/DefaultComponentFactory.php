<?php
namespace application;

use controllers\HomeController;
use services\ReservationsService;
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

    /**
     * @param string $controller_name le nom du contrôleur à instancier
     * @return mixed le contrôleur créé
     * @throws NoControllerAvailableForNameException si aucun contrôleur
     *         n'a été trouvé
     */
    public function buildControllerByName(string $controller_name): mixed {
        return match ($controller_name) {
            "Home" => $this->buildHomeController(),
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

    /** @return HomeController le contrôleur de la page d'accueil */
    private function buildHomeController(): HomeController {
        return new HomeController($this->buildReservationsService());
    }
}