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
     * Gère la vue de la création d'une salle
     * @param \PDO $pdo la connexion à la BDD
     * @return \yasmf\View la vue à renvoyer au routeur
     */
    public function creer(PDO $pdo = null): View {
        $vue = new View("views/gestionSalles/creationSalle");

        /* Récupération des données du formulaire */
        $roomName = HttpHelper::getParam("roomName") ?: "";
        $roomCapacity = HttpHelper::getParam("roomCapacity") ?: "";
        $nbComputer = HttpHelper::getParam("nbComputer") ?: "";
        $hasProjector = HttpHelper::getParam("hasProjector") ?: "";
        $hasXXLScreen = HttpHelper::getParam("hasXXLScreen") ?: "";
        $hasPrinter = HttpHelper::getParam("hasPrinter") ?: "";
        $typeMaterielSelectionne = HttpHelper::getParam("typeMateriel") ?: "";
        $logicielsSelectionnes = isset($_POST["logicielsInstalles"]) ? $_POST["logicielsInstalles"] : "";

        $typesMaterielPossibles = $this->sallesService->getTypesMateriel($pdo);
        $logicielsPossibles = $this->sallesService->getLogiciels($pdo);

        $isRoomNameTaken = $this->sallesService->isRoomNameAlreadyTaken($pdo, $roomName);

        if ($roomName != "" 
            && !$isRoomNameTaken
            && is_numeric($roomCapacity) && $roomCapacity > 0
            && is_numeric($nbComputer) && $nbComputer > 0) {
                
                if ($this->sallesService->createNewRoom($pdo, $roomName, $roomCapacity, 
                                                        $hasProjector, $hasXXLScreen, 
                                                        $nbComputer, $hasPrinter, 
                                                        $typeMaterielSelectionne, 
                                                        $logicielsSelectionnes)) {

                    $vue->setVar('toastType', 'success');
                    $vue->setVar('toastMessage', 
                                    "La salle $roomName a été créée avec succès.");        
                                    
                    /* Remise à 0 des paramètres */

                    $vue->setVar("roomName", "");
                    $vue->setVar("roomCapacity", "undefined");
                    $vue->setVar( "nbComputer", "");
                    $vue->setVar("hasProjector", "undefined");
                    $vue->setVar("hasXXLScreen", "undefined");
                    $vue->setVar("hasPrinter", "");
                    $vue->setVar("logicielsPossibles", $logicielsPossibles);
                    $vue->setVar("typesMaterielPossibles", $typesMaterielPossibles);
                    $vue->setVar("logicielsSelectionnes", null);
                    $vue->setVar("typeMaterielSelectionne", null);
                } else {
                    $vue->setVar('toastType', 'error');
                    $vue->setVar('toastMessage', 
                                  "La salle $roomName n'a pas pu être créée.");
                }
                
                return $vue;
        } else if ($isRoomNameTaken) {
            $vue->setVar('toastType', 'error');
            $vue->setVar('toastMessage', 
                          "Une salle existe déjà au nom de $roomName.");
        }

        $vue->setVar("roomName", $roomName);
        $vue->setVar("roomCapacity", $roomCapacity);
        $vue->setVar( "nbComputer", $nbComputer);
        $vue->setVar("hasProjector", $hasProjector);
        $vue->setVar("hasXXLScreen", $hasXXLScreen);
        $vue->setVar("hasPrinter", $hasPrinter);
        $vue->setVar("logicielsPossibles", $logicielsPossibles);
        $vue->setVar("typesMaterielPossibles", $typesMaterielPossibles);
        $vue->setVar("logicielsSelectionnes", $logicielsSelectionnes);
        $vue->setVar("typeMaterielSelectionne", $typeMaterielSelectionne);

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
}