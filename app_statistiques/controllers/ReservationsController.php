<?php
namespace controllers;

use PDO;
use PDOException;
use services\ReservationsService;
use services\ComptesService;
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
    private ComptesService $comptesService;
    private SallesService $sallesService;

    /**
     * Créé un nouveau contrôleur gérant les réservations.
     * @param ReservationsService $reservationsService le modèle
     */
    public function __construct(ReservationsService $reservationsService, 
                                ComptesService $comptesService,
                                SallesService $sallesService) {
        $this->reservationsService = $reservationsService;
        $this->comptesService = $comptesService;
        $this->sallesService = $sallesService;
    }

    /**
     * Action pour afficher la page de création d'une réservation
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue de la création d'une réservation
     */
    public function creer(PDO $pdo): View {

        /* Affichage d'erreur si base de données innaccessible */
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


        $view = new View("views/gestionReservations/creationReservation");

        $salles = $this->sallesService->getSalles($pdo);
        $activites = $this->reservationsService->getActivites($pdo);

        /* Récupération des paramètres HTTP */
        $nom = HttpHelper::getParam("lastname");
        $prenom = HttpHelper::getParam("firstname");
        $telephone = HttpHelper::getParam("phone") ?: null;
        $login = HttpHelper::getParam("login");
        $pwd = HttpHelper::getParam("password");
        $role = HttpHelper::getParam("role");

        if ($nom !== null || $prenom !== null 
            || $login !== null || $pwd !== null) { // création
            
            $erreur = false; // pour contrôle d'initialisation
            $toastType = "error"; // type de toast le plus fréquent

            /* Vérification de la validité des champs */
            if (strlen($nom) > 0 && strlen($nom) <= 50
                && strlen($prenom) > 0 && strlen($prenom) <= 50
                && ($telephone == null || preg_match('/^[0-9]{4}$/', $telephone))
                && strlen($login) > 0 && strlen($login) <= 50
                && strlen($pwd) > 0 && strlen($role) > 0) { // champs corrects
            
                /* On vérifie que l'utilisateur n'existe pas déjà */
                if ($this->comptesService->utilisateurExiste($pdo, $login)) {
                    $erreur = true;
                    $toastMessage = "L'utilisateur " . $login . " existe déjà.";
                }

                $personneExiste
                = $this->comptesService->personneExiste($pdo, $nom, $prenom);
                
                /* Si la personne existe, on vérifie qu'elle n'a pas de compte */
                if ($personneExiste) {
                    $personneId
                    = $this->comptesService->getPersonneId($pdo, $nom, $prenom);

                    if ($this->comptesService
                             ->hasUserAccount($pdo, $personneId)) {

                        $erreur = true;
                        $toastMessage = "Cette personne dispose déjà d'un compte.";
                    }
                }

                if (!$erreur) { // création de l'utilisateur
                    if($this->comptesService
                            ->creerUtilisateur($pdo, $login,
                                               $pwd, $role, $nom, 
                                               $prenom, $telephone,
                                               !$personneExiste)) {

                        // succès de la création
                        $toastType = "success";
                        $toastMessage = "L'" . ($role == "1"
                                                ? "<b>administrateur</b> "
                                                : "utilisateur ");
                        $toastMessage .= $nom . " " . $prenom;
                        $toastMessage .= " a été créé avec succès.";
                    } else { // échec de la création
                        $toastMessage
                        = "Erreur lors de la création de l'utilisateur.";
                    }
                }
            } else {
                $toastMessage = "Veuillez vérifier les champs.";
            }

            /* On repasse les champs à la vue */
            $view->setVar('nom', $nom);
            $view->setVar('prenom', $prenom);
            $view->setVar('tel', $telephone);
            $view->setVar('login', $login);
            $view->setVar('pwd', $pwd);
            $view->setVar('role', $role);
            $view->setVar("toastType", $toastType);
            $view->setVar("toastMessage", $toastMessage);
        }
        $view->setVar("salles", $salles);
        $view->setVar("activites", $activites);

        return $view;
    }

}