<?php
namespace controllers;

use PDO;
use services\ReservationsService;
use services\SallesService;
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
    private SallesService $sallesService;

    /**
     * Créé un nouveau contrôleur gérant les réservations.
     * @param ReservationsService $reservationsService le modèle
     * @param SallesService $sallesService le modèle pour récupérer
     *                      les salles
     */
    public function __construct(ReservationsService $reservationsService,
                                SallesService $sallesService) {

        $this->reservationsService = $reservationsService;
        $this->sallesService = $sallesService;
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

    /**
     * Action pour afficher la page de création d'une réservation.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue de la création d'une réservation
     */
    public function creer(PDO $pdo): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        if ($pdo != null) {
            $view = new View("views/gestionReservations/creationReservation");

            $salles = $this->sallesService->getSalles($pdo);
            $activites = $this->reservationsService->getActivites($pdo);
        }

        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null || $salles == null || $activites == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        /* Récupération des paramètres HTTP */
        $salle = HttpHelper::getParam("salle");
        $activite = HttpHelper::getParam("activite");
        $details = HttpHelper::getParam("details");
        $date = HttpHelper::getParam("date");
        $heureDebut = HttpHelper::getParam("heureDebut");
        $heureFin = HttpHelper::getParam("heureFin");

        $intervenantExterieur = HttpHelper::getParam("intervenantExterieur");
        $nom = HttpHelper::getParam("lastname");
        $prenom = HttpHelper::getParam("firstname");
        $telephone = HttpHelper::getParam("phone") ?: null;
        $organisme = HttpHelper::getParam("organisme");

        if ($salle !== null || $activite !== null 
            || $details !== null || $date !== null
            || $heureDebut !== null || $heureFin !== null
            || $intervenantExterieur !== null
            || $nom !== null || $prenom !== null
            || $telephone !== null || $organisme !== null) { // création
            
            $toastType = "error"; // type de toast le plus fréquent

            /* Vérification de la validité des champs */
            $inserer = false;            
            if ($salle != "" && $activite != "" 
                && ($details == "" || strlen($details) < 255)
                && $heureDebut < $heureFin ) {
                
                if($this->reservationsService
                        ->dejaReserve($pdo, $salle, $date,
                                      $heureDebut, $heureFin)) {

                    $toastMessage 
                    = "La salle est déjà réservée sur cette plage horaire.";
                } else {
                    $intervenant = $intervenantExterieur == 'on' 
                                   && ($activite == "Formation" 
                                       || $activite == "Prêt" 
                                       || $activite == "Location");
                    $inserer
                    = !$intervenant
                      || (/* $intervenant true */
                          $nom != "" && strlen($nom) < 50
                          && $prenom != "" && strlen($prenom) < 50 
                          && ($telephone == null 
                              || preg_match('/^[0-9]{10}$/', $telephone)));

                    if (!$inserer) {
                        $toastMessage 
                        = "Vous devez saisir le nom et le prénom de l'intervenant.";
                    }
                }
            }

            if ($inserer) {
                /* Insertion */
                if ($activite == "Réunion"
                    || $activite == "Entretien de la salle"
                    || $activite == "Autre") { // pas d'intervenant possible

                    $intervenant = false;
                    $nom = null;
                    $prenom = null;
                    $telephone = null;
                    $organisme = null;
                } else if ($activite == "Formatiion") { // pas d'organisme
                    $organisme = null;
                }
                
                $succes_creation
                = $this->reservationsService
                       ->creerReservation($pdo, $salle, $_SESSION["id"], $activite,
                                          $date, $heureDebut, $heureFin, $details,
                                          $intervenant, $nom, $prenom, $telephone, 
                                          $organisme);

                if ($succes_creation) {
                    $toastType = "success";
                    $toastMessage 
                    = "Création réussie. Votre réservation à bien été enregistrée.";
                } else {
                    $toastMessage 
                    = "Echec de la création. Veuillez vérifier les champs.";
                }
            }
            
            /* On repasse les champs à la vue */
            $view->setVar('salle', $salle);
            $view->setVar('activite', $activite);
            $view->setVar('details', $details);
            $view->setVar('date', $date);
            $view->setVar('heureDebut', $heureDebut);
            $view->setVar('heureFin', $heureFin);
            $view->setVar('intervenantExterieur', $intervenantExterieur);
            $view->setVar('nom', $nom);
            $view->setVar('prenom', $prenom);
            $view->setVar('tel', $telephone);
            $view->setVar('organisme', $organisme);
            $view->setVar("toastType", $toastType);
            $view->setVar("toastMessage", $toastMessage);
        }
        $view->setVar("salles", $salles);
        $view->setVar("activites", $activites);

        return $view;
    }

    /**
     * Tente de supprimer une réservation de la liste des réservations.
     * Les seules personnes ayant le droit de supprimer une réservation
     * sont les utilisateurs ayant effectués la réservation.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue à afficher
     */
    public function delete(PDO $pdo = null): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }

        /* Récupération de la réservation à supprimer et de l'id de session*/
        $resaId = HttpHelper::getParam("resaId") ?: "";
        $userId = $_SESSION["id"] ?: "";

        /* Récupération des informations */
        if ($pdo != null) {
            /* On renverra la vue de la consultation si tout se déroule bien */
            $view = $this->index($pdo);

            $isValidReservationId
            = $this->reservationsService->isValidReservationId($pdo, $resaId);
            $isUsersReservation
            = $this->reservationsService
                   ->isUsersReservation($pdo, $userId, $resaId);
        }

        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null
            || $isValidReservationId === null || $isUsersReservation === null) {

            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        $toastType = "error";
        /* Vérification que la réservation existe et ne soit pas réservée */
        if ($resaId == "" || !$isValidReservationId) {
            // Cette réservation n'existe pas dans la BDD ou est érronée
            $toastMessage = "La réservation à supprimer n'existe pas ou plus.";
        } else if (!$isUsersReservation) {
            // Ce n'est pas une réservation de l'utilisateur
            $toastMessage = "La réservation à supprimer n'est pas associée"
                            . " à votre compte.";

        // La réservation existe et n'est pas réservée 
        } else if ($this->reservationsService->deleteReservation($pdo, $resaId)) {
            $view = $this->index($pdo); // La page a été actualisée
            $toastType = 'success';
            $toastMessage
            = "La réservation a été supprimée avec succès.";
        } else {
            $toastMessage = "Une erreur est survenue dans la suppression.";
        }

        $view->setVar('toastType', $toastType);
        $view->setVar('toastMessage', $toastMessage);
        return $view;
    }
}