<?php
namespace controllers;

use PDO;
use services\SallesService;
use yasmf\View;
use yasmf\HttpHelper;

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
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue avec la consultation des salles
     */
    public function index(PDO $pdo = null): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }
        /* Affichage d'erreur si utilisateur non administrateur */
        if (!AuthentificationController::isUserAdmin()) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "403");
            $view->setVar("nomErreur", "Permissions d'administrateur manquantes");
            return $view;
        }

        if ($pdo != null) {
            /* Récupération des logiciels que l'on peut filtrer */
            $logiciels = $this->sallesService->getLogiciels($pdo);
        }
        
        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null || $logiciels == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        $vue = new View("views/gestionSalles/consultationSalles");

        /* Passage des informations des listes */
        $vue->setVar("logiciels", $logiciels);

        /* Récupération des filtres */
        $identifiant = HttpHelper::getParam("identifiant") ?: "";
        $vue->setVar("identifiant", $identifiant);

        $capacite = HttpHelper::getParam("capacite") ?: "0";
        $vue->setVar("capacite", $capacite);

        $videoProjecteur = HttpHelper::getParam("videoProjecteur") ?: "ind";
        $vue->setVar("videoProjecteur", $videoProjecteur);
        $videoProjecteur = $videoProjecteur == "ind"
                           ? null : $videoProjecteur == "yes";

        $ecranXXL = HttpHelper::getParam("ecranXXL") ?: "ind";
        $vue->setVar("ecranXXL", $ecranXXL);
        $ecranXXL = $ecranXXL == "ind" ? null : $ecranXXL == "yes";

        $nbOrdinateurs = HttpHelper::getParam("nbOrdinateurs") ?: "0";
        $vue->setVar("nbOrdinateurs", $nbOrdinateurs);
        
        $typeMateriel = HttpHelper::getParam("typeMateriel") ?: "";
        $vue->setVar("typeMateriel", $typeMateriel);
        
        $logicielsInstalles = isset($_POST["logicielsInstalles"])
                              ? $_POST["logicielsInstalles"] : [];
        $vue->setVar("logicielsInstalles", $logicielsInstalles);

        $imprimante = HttpHelper::getParam("imprimante") ?: "ind";
        $vue->setVar("imprimante", $imprimante);
        $imprimante = $imprimante == "ind" ? null : $imprimante == "yes";
        
        $salles= $this->sallesService
                       ->getSalles($pdo, $identifiant, intval($capacite),
                                   $videoProjecteur, $ecranXXL,
                                   $nbOrdinateurs, $typeMateriel,
                                   $logicielsInstalles, $imprimante);
        $vue->setVar("salles", $salles);
        
        /* Affichage d'erreur en cas d'erreur dans l'exécution de la requête */
        if ($salles == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Erreur interne à la base de données");
            return $view;
        }

        return $vue;
    }

    /**
     * Suppression des filtres de la consultation des salles.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la page de consultation des salles
     */
    public function viderFiltres(PDO $pdo): View {
        /* Suppression des filtres */
        $_POST["identifiant"] = null;
        $_POST["capacite"] = null;
        $_POST["videoProjecteur"] = null;
        $_POST["ecranXXL"] = null;
        $_POST["nbOrdinateurs"] = null;
        $_POST["typeMateriel"] = null;

        /* Récupération de la vue */
        return $this->index($pdo);
    }

    /**
     * Permet de supprimer une salle
     * 
     * @param PDO $pdo, l'objet lié à la base de données
     * @return View la page de consultation des salles
     */
    public function delete(PDO $pdo = null): View {
        session_start();
        /* Redirection vers la connexion si utilisateur non connecté */
        if (!AuthentificationController::isUserLoggedIn()) {
            header("Location: index.php?controller=Authentification");
            exit();
        }
        /* Affichage d'erreur si utilisateur non administrateur */
        if (!AuthentificationController::isUserAdmin()) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "403");
            $view->setVar("nomErreur", "Permissions d'administrateur manquantes");
            return $view;
        }

        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        /* On renvoi la vue de la consultation si tout se déroule bien */
        $view = $this->index($pdo);

        /* Récupération de la salle à supprimer */
        $roomId = HttpHelper::getParam("roomId") ?: "";

        $isValidRoom = !$this->sallesService->isValidRoomId($pdo, $roomId);
        $isRoomBooked = $this->sallesService->isRoomBooked($pdo, $roomId);

        if ($isValidRoom === null || $isRoomBooked === null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Connexion à la base de 
                                        données interrompue");
        } else if ($roomId == "" || !$isValidRoom) {
            /* Vérification que la salle existe et ne soit pas réservée */
            $view->setVar('toastType', 'error');
            $view->setVar('toastMessage', 
                          "La salle à supprimer n'existe pas ou plus.");
            
        } else if ($isRoomBooked) {
            $view->setVar('toastType', 'error');
            $view->setVar('toastMessage', 
                          "La salle est réservée et ne peux pas être supprimée !");
        
        } else { // La salle existe et n'est pas réservée 
            $hasWorked = $this->sallesService->deleteRoom($pdo, $roomId);

            if ($hasWorked) {
                $view = $this->index($pdo); // La page a été actualisée
                $view->setVar('toastType', 'success');
                $view->setVar('toastMessage', 
                              "La salle a été supprimée avec succès !");
            } else {
                $view = $this->index($pdo); // La page a été actualisée
                $view->setVar('toastType', 'error');
                $view->setVar('toastMessage', 
                              "La suppression n'a pas aboutie");
            }


        }
        return $view;
    }
}