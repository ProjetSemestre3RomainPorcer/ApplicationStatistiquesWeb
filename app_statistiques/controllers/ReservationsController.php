<?php
namespace controllers;

use PDO;
use PDOException;
use services\ReservationsService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur gérant la consultation, l'ajout, la modification et
 * la suppression de réservations.
 * 
 * @autor Groupe S3
 */
class ReservationsController {

    private ReservationsService $reservationsService;

    /**
     * Créé un nouveau contrôleur gérant les réservations.
     * @param ReservationsService $reservationsService le modèle
     */
    public function __construct(ReservationsService $reservationsService) {
        $this->reservationsService = $reservationsService;
    }

    /**
     * Action par défaut pour afficher la page de consultation
     * des réservations.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de consultation
     */
    public function index(PDO $pdo = null): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        if ($pdo !== null) {
            $listeActivites = $this->reservationsService->getActivites($pdo);
        }

        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null || $listeActivites == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        $vue = new View("views/gestionReservations/consultationReservations");

        /* Vérifie si on ne veut que les réservations de la personne connectée */
        $userId = -1;

        if (isset($_POST["own-reservation"])
            && $_POST["own-reservation"] == "on") {

            $userId = $_SESSION["id"];
        }

        $employeeName = HttpHelper::getParam('employeeName') ?: "";
        $activityName = HttpHelper::getParam('activityName') ?: "";
        $roomName = HttpHelper::getParam("roomName") ?: "";
        $minDate = HttpHelper::getParam("dateMin") ?: "";
        $maxDate = HttpHelper::getParam("dateMax") ?: "";
        $minHours = HttpHelper::getParam("hourMin") ?: "";
        $maxHours = HttpHelper::getParam("hourMax") ?: "";

        /* 
         * Récupération des réservations de tous les utilisateurs
         * ou de celui connecté 
         */
        $reservations = $this->reservationsService
                                ->getReservations($pdo, $userId, 
                                                $employeeName, $activityName, 
                                                $roomName, $minDate,
                                                $maxDate, $minHours, $maxHours);
        if ($reservations != null) {
            $vue->setVar("recherche", $reservations);
        }
        $vue->setVar("listeActivites", $listeActivites);

        return $vue;
    }

    /**
     * Suppression des filtres de la consultation des réservations.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la page de consultation des réservations
     */
    public function viderFiltres(PDO $pdo = null): View {
        /* Suppression des filtres */
        $_POST["own-reservation"] = null;
        $_POST["employeeName"] = null;

        /* Récupération de la vue */
        return $this->index($pdo);
    }

    /* TODO : Modification d'une réservation */

    /**
     * Tente de supprimer une réservation de la liste des réservations.
     * Les seules personnes ayant le droit de supprimer une réservation
     * sont les utilisateurs ayant effectués la réservation.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue à afficher
     */
    public function delete(PDO $pdo = null): View {
        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }
        
        /* On renverra la vue de la consultation si tout se déroule bien */
        $view = $this->index($pdo);

        /* Récupération de la réservation à supprimer et de l'id de session*/
        $resaId = HttpHelper::getParam("resaId") ?: "";
        $userId = $_SESSION["id"] ?: "";

        /* Vérification que la réservation existe et ne soit pas réservée */
        if ($resaId == "" 
            || !$this->reservationsService->isValidReservationId($pdo, $resaId)) {
            // Cette réservation n'existe pas dans la BDD ou est érronée
            $view->setVar('toastType', 'error');
            $view->setVar('toastMessage', 
                          "La réservation à supprimer n'existe pas ou plus.");
        } else if (!$this->reservationsService->isUsersReservation($pdo, 
                                                                   $userId, 
                                                                   $resaId)) {
            // Ce n'est pas une réservation de l'utilisateur
            $view->setVar('toastType', 'error');
            $view->setVar('toastMessage', 
                          "La réservation à supprimer n'est pas associée"
                          . " à ce compte ! $userId , $resaId");
        } else { // La réservation existe et n'est pas réservée 
            $this->reservationsService->deleteReservation($pdo, $resaId);
            $view = $this->index($pdo); // La page a été actualisée
            $view->setVar('toastType', 'success');
            $view->setVar('toastMessage', 
                          "La réservation $resaId a été supprimée avec succès !");
        }
        return $view;
    }
}