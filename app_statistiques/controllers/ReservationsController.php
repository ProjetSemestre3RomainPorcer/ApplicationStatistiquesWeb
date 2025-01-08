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
                    $intervenant = $intervenantExterieur == 'on';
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
}