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

        $isModificationEnCours = HttpHelper::getParam("edition") != null;

        /* Récupération des informations courantes ou modifiées de la salle */
        $nomActuel = $salle["nom"];
        $nom = HttpHelper::getParam("nom") ?: $nomActuel;
        $capacite = HttpHelper::getParam("capacite") ?: $salle["capacite"];
        $nbOrdinateurs = $isModificationEnCours
                         ? HttpHelper::getParam("nbOrdinateurs")
                         : $salle["nbOrdinateurs"];
        $typeMateriel = $isModificationEnCours
                        ? HttpHelper::getParam("typeMateriel")
                        : $salle["typeMateriel"];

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

        if ($isModificationEnCours) { // formulaire envoyé
            /* Modification des informations de la salle */
            self::editRoomInformation($pdo, $view, $nom, $capacite, 
                                      $videoProjecteur, $ecranXXL,
                                      $nbOrdinateurs, $imprimante);

            /* Modification du type de matériel */
            if ($typeMateriel != $salle["typeMateriel"]) {
                self::editRoomEquipment($pdo, $view, $typeMateriel ?: "");
            }

            /* Modification des logiciels installés */
            if ($logicielsInstalles != $logicielsActuels) {
                self::editRoomSoftware($pdo, $view,
                                       $logicielsInstalles, $logicielsActuels);
            }
        }

        return $view;
    }

    /**
     * Modifie les informations d'une salle.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @param View $view la vue de la page de modification
     * @param string $nom nom de la salle
     * @param string $capacite capacité de la salle
     * @param string $videoProjecteur présence d'un vidéo projecteur
     * @param string $ecranXXL présence d'un écran XXL
     * @param string $nbOrdinateurs le nombre d'ordinateurs de la salle
     * @param string $imprimante présence d'une imprimante
     */
    private function editRoomInformation(PDO $pdo, View &$view, 
        string $nom, string $capacite, string $videoProjecteur,
        string $ecranXXL, string $nbOrdinateurs, string $imprimante) {

        $toastType = "error"; // type de toast le plus fréquent

        /* Mise à null des champs vides */
        if ($nbOrdinateurs == "") { // champ saisi vide
            $nbOrdinateurs = null;
        }
        $videoProjecteur = $videoProjecteur == "unspecified"
                           ? null : ($videoProjecteur == "yes");
        $ecranXXL = $ecranXXL == "unspecified" ? null : ($ecranXXL == "yes");
        $imprimante = $imprimante == "unspecified"
                      ? null : ($imprimante == "yes");

        /* Vérification de validité des champs */
        if (strlen($nom) < 1 || ctype_space($nom)) {
            $toastMessage = "Le nom de la salle ne peut pas être vide.";
        } else if (strlen($nom) > 150) {
            $toastMessage
            = "Le nom de la salle ne peut pas excéder 150 caractères.";
        } else if (!is_numeric($capacite) || $capacite < 0) {
            $toastMessage = "La capacité doit être un nombre positif.";
        } else if ($nbOrdinateurs != null // champ saisi non vide
                   && (!is_numeric($nbOrdinateurs) || $nbOrdinateurs < 0)) {
            $toastMessage
            = "Le nombre d'ordinateurs doit être un nombre positif.";

        } else {
            // TODO modification de salle (UPDATE)
        }

        $view->setVar("toastType", $toastType);
        $view->setVar("toastMessage", $toastMessage);
    }

    /**
     * Modifie le type de matériel d'une salle.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @param View $view la vue de la page de modification
     * @param string $typeMateriel le type de matériel à modifier
     */
    private function editRoomEquipment(PDO $pdo,
                                       View &$view, string $typeMateriel) {
                                        
        if ($typeMateriel == "") { // aucun type de matériel sélectionné
            $typeMateriel = null;
        }

        // TODO vérification des champs
        
        // TODO modif types matériel (plusieurs rqt)
    }

    /**
     * Modifie les logiciels installés dans une salle.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @param View $view la vue de la page de modification
     * @param string $installes les logiciels à avoir dans la salle
     * @param string $anciens les logiciels anciennement installés
     */
    private function editRoomSoftware(PDO $pdo, View &$view,
                                      array $installes, array $anciens) {

        // TODO vérification des champs
        
        // TODO modif logiciels (plusieurs rqt)

        // TODO cas où aucun logiciel n'est sélectionné
        
        // TODO logiciel supprimé + présent dans aucune salle => supprimer de la BD
    }
}