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
     * Action pour modifier une salle.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de modification
     */
    public function edit(PDO $pdo = null): View {        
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
        /* Affichage d'erreur si utilisateur non administrateur */
        if (!AuthentificationController::isUserAdmin()) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "403");
            $view->setVar("nomErreur", "Permissions d'administrateur manquantes");
            return $view;
        }

        $id = HttpHelper::getParam("roomId") ?: "";

        /* Récupération des informations de la base de données */
        $salle = $this->sallesService->getSalle($pdo, $id)->fetch();
        if (!$salle) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "404");
            $view->setVar("nomErreur", "Salle introuvable");
            return $view;
        }

        $logicielsActuels = $this->sallesService->getLogicielsSalle($pdo, $id);
        $typesMaterielPossibles = $this->sallesService->getTypesMateriel($pdo);
        $logicielsPossibles = $this->sallesService->getLogiciels($pdo);

        if ($salle == null
            || $logicielsActuels == null
            || $typesMaterielPossibles == null
            || $logicielsPossibles == null) {
                
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }

        $view = new View("views/gestionSalles/modificationSalle");

        $view->setVar("typesMaterielPossibles", $typesMaterielPossibles);
        $view->setVar("logicielsPossibles", $logicielsPossibles);

        /* Récupération des informations courantes ou modifiées de la salle */
        $nomActuel = $salle["nom"];
        $nom = HttpHelper::getParam("nom") ?: $nomActuel;
        $capacite = HttpHelper::getParam("capacite") ?: $salle["capacite"];
        $nbOrdinateurs
        = HttpHelper::getParam("nbOrdinateurs") ?: $salle["nbOrdinateurs"];
        $typeMateriel
        = HttpHelper::getParam("typeMateriel") ?: $salle["typeMateriel"];

        // informations booléennes
        $videoProjecteur = HttpHelper::getParam("videoProjecteur")
                           ?: ($salle["videoProjecteur"] === null
                               ? "unspecified"
                               : ($salle["videoProjecteur"] == 1 ? "yes" : "no"));
        $ecranXXL = HttpHelper::getParam("ecranXXL")
                    ?: ($salle["ecranXXL"] === null
                        ? "unspecified"
                        : ($salle["ecranXXL"] == 1 ? "yes" : "no"));
        $imprimante = HttpHelper::getParam("imprimante")
                    ?: ($salle["imprimante"] === null
                        ? "unspecified"
                        : ($salle["imprimante"] == 1 ? "yes" : "no"));

        // liste de logiciels
        $logicielsInstalles = $_POST["logicielsInstalles"] ?: $logicielsActuels;

        /* Passage des paramètres à la vue */
        $view->setVar("roomId", $id);
        $view->setVar("nomActuel", $nomActuel);
        $view->setVar("nom", $nom);
        $view->setVar("capacite", $capacite);
        $view->setVar("nbOrdinateurs", $nbOrdinateurs);
        $view->setVar("typeMateriel", $typeMateriel);
        $view->setVar("videoProjecteur", $videoProjecteur);
        $view->setVar("ecranXXL", $ecranXXL);
        $view->setVar("imprimante", $imprimante);
        $view->setVar("logicielsInstalles", $logicielsInstalles);

        // TODO modification de salle (UPDATE)

        // TODO modif types matériel SI DIFFERENT (plusieurs rqt)
        // TODO modif logiciels SI DIFFERENT (plusieurs rqt)

        // TODO logiciel supprimé + présent dans aucune salle => supprimer de la BD

        return $view;
    }
}