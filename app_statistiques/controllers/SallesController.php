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

        /* Passage des informations */
        $vue->setVar("logiciels", $logiciels);
        $vue->setVar("isAdmin", AuthentificationController::isUserAdmin());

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
     * Gère la vue de la création d'une salle.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue à renvoyer au routeur
     */
    public function creer(PDO $pdo = null): View {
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

        $vue = new View("views/gestionSalles/creationSalle");

        /* Récupération des données du formulaire */
        $isTechRoom = HttpHelper::getParam("isTechRoom") ?: "";
        $roomName = HttpHelper::getParam("roomName") ?: "";
        $roomCapacity = HttpHelper::getParam("roomCapacity") ?: "";
        $hasProjector = HttpHelper::getParam("hasProjector") ?: "";
        $hasXXLScreen = HttpHelper::getParam("hasXXLScreen") ?: "";

        if ($isTechRoom == 'on') { // salle informatique
            $nbComputer = HttpHelper::getParam("nbComputer") ?: "";
            $hasPrinter = HttpHelper::getParam("hasPrinter") ?: "";
            $typeMaterielSelectionne = HttpHelper::getParam("typeMateriel") ?: "";
            $logicielsSelectionnes = isset($_POST["logicielsInstalles"])
                                     ? $_POST["logicielsInstalles"] : [];
        } else {
            $nbComputer = "";
            $hasPrinter =  "";
            $typeMaterielSelectionne = "";
            $logicielsSelectionnes = [];
        }

        $isRoomNameTaken = false;
        if ($pdo != null) {
            $typesMaterielPossibles = $this->sallesService->getTypesMateriel($pdo);
            $logicielsPossibles = $this->sallesService->getLogiciels($pdo);

            if ($roomName != "") {
                $isRoomNameTaken
                = $this->sallesService->isRoomNameAlreadyTaken($pdo, $roomName);
            }
        }

        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null || $typesMaterielPossibles === null
            || $logicielsPossibles === null || $isRoomNameTaken === null) {

            $view = new View("views/erreur");
            $view->setVar("codeErreur", "503");
            $view->setVar("nomErreur", "Base de données inaccessible");
            return $view;
        }
        
        /* 
         * Vérification de la cohérence des champs 
         * si une salle est informatique 
         */
        if ($isTechRoom == 'on'
            && (($nbComputer == null || $nbComputer < 1 
                || $typeMaterielSelectionne == "")
                || count($logicielsSelectionnes) == 0)) {
                /* Les données de la salle sont incohérentes */
                $vue->setVar('toastType', 'error');
                $vue->setVar('toastMessage', 
                             "Une salle informatique doit avoir un nombre "
                             . "d'ordinateurs, un type de matériel et des logiciels.");

        } else if ($roomCapacity !== "" & $roomCapacity < 1) {
                /* La capacité de la salle est érronée */
                $vue->setVar('toastType', 'error');
                $vue->setVar('toastMessage', 
                             "Une salle doit avoir une capacité positive.");
        } else if ($roomCapacity === "") {
            /* La capacité de la salle est érronée */
                $vue->setVar('toastType', 'error');
                $vue->setVar('toastMessage', 
                             "Une salle doit avoir de renseigné une capacité.");
        } else if ($roomName != "" 
                   && !$isRoomNameTaken
                   && is_numeric($roomCapacity) && $roomCapacity > 0) {
            
            $idSalle 
            = $this->sallesService
                    ->createNewRoom($pdo, $roomName, $roomCapacity, 
                                    $hasProjector, $hasXXLScreen, 
                                    $nbComputer, $hasPrinter);
            
            if ($idSalle > 0
                && $this->sallesService
                        ->updateRoomSoftware($pdo, $idSalle, $logicielsSelectionnes)
                && (!$isTechRoom || $this->sallesService
                        ->updateRoomEquipment($pdo, $idSalle, $typeMaterielSelectionne))) {

                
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
                $vue->setVar("typeMaterielSelectionne", -1);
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
        $vue->setVar("isTechRoom", $isTechRoom);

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
        $isRoomBooked = $this->sallesService->isRoomBooked($pdo, $id);

        if ($salle == null
            || $logicielsActuels === null
            || $typesMaterielPossibles == null
            || $logicielsPossibles == null || $isRoomBooked === null) {
                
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
        if ($nbOrdinateurs == 0 || $nbOrdinateurs == "") {
            $nbOrdinateurs = null;
        }
        $typeMateriel = $isModificationEnCours
                        ? HttpHelper::getParam("typeMateriel")
                        : $salle["typeMateriel"];

        /* Mise à null si l'élément par défaut est sélectionné */
        if ($typeMateriel == "null") {
            $typeMateriel = null;
        }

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
        $logicielsInstalles = $isModificationEnCours
                              ? $_POST["logicielsInstalles"]
                              : $logicielsActuels;

        /* Passage des paramètres à la vue */
        $view->setVar("roomId", $id);
        $view->setVar("nom", $nom);
        $view->setVar("capacite", $capacite);
        $view->setVar("nbOrdinateurs", $nbOrdinateurs);
        $view->setVar("typeMateriel", $typeMateriel);
        $view->setVar("videoProjecteur", $videoProjecteur);
        $view->setVar("ecranXXL", $ecranXXL);
        $view->setVar("imprimante", $imprimante);
        $view->setVar("logicielsInstalles", $logicielsInstalles);
        $view->setVar("isRoomBooked", $isRoomBooked);

        if ($isModificationEnCours) { // formulaire envoyé
            $toastType = "error"; // type de toast le plus courant
    
            /* Vérification de validité des champs */
            $toastMessage = null; // pour contrôle d'initialisation
            if ($nbOrdinateurs !== null // salle informatique
                && ($typeMateriel === null
                    || $logicielsInstalles === null
                    || $imprimante == "unspecified") /* champ(s) manquant(s) */) {

                $toastMessage = "Si la salle a un nombre d'ordinateurs, elle "
                                . "doit aussi avoir un type de matériel, un "
                                . "ou des logiciels et la présence d'une "
                                . "imprimante définie";

            } else if (($typeMateriel !== null
                        || $logicielsInstalles !== null
                        || $imprimante != "unspecified") // salle informatique
                       && $nbOrdinateurs === null /* nbOrdinateurs manquant */) {

                $toastMessage = "Une salle informatique doit avoir un "
                                . "nombre d'ordinateurs";
            } else if (self::areEditedFieldsValid($toastMessage, $nom, $capacite,
                                           $nbOrdinateurs, $typeMateriel, )) {
                $succesModificationMateriel = true; // contrôle d'initialisation
                $succesModificationLogiciels = true; // contrôle d'initialisation

                $pdo->beginTransaction(); // début transaction

                /* Modification des informations de la salle */
                $succesModificationInformations
                = $this->sallesService
                       ->updateRoomInformation($pdo, $id, $nom, $capacite,
                                               $videoProjecteur, $ecranXXL,
                                               $nbOrdinateurs, $imprimante);
                
                /* Modification du type de matériel */
                if ($succesModificationInformations // succès première requête
                    && $typeMateriel !== $salle["typeMateriel"]) {

                    $succesModificationMateriel
                    = $this->sallesService
                           ->updateRoomEquipment($pdo, $id, $typeMateriel);
                }

                /* Modification des logiciels installés */
                if ($succesModificationInformations // succès première requête
                    && $succesModificationMateriel // succès deuxième requête
                    && ($logicielsInstalles != $logicielsActuels
                        || $logicielsInstalles === null)) {

                    $succesModificationLogiciels
                    = $this->sallesService
                           ->updateRoomSoftware($pdo, $id, $logicielsInstalles);
                }

                if ($succesModificationInformations
                    && $succesModificationMateriel
                    && $succesModificationLogiciels) { // succès des requêtes

                    $pdo->commit(); // fin de transaction

                    /* Message de succès */                        
                    $toastType = 'success';
                    $toastMessage = 'Les modifications ont été enregistrées.';

                    $nomActuel = $nom; // actualisation du nom de la salle
                } else {
                    $pdo->rollBack(); // fin de transaction

                    if ($succesModificationInformations === null) {
                        /* Le nom est déjà utilisé */
                        $toastMessage = "Ce nom de salle est déjà utilisé.";
                    } else { // erreur d'insertion autre
                        $toastMessage = 'Une erreur est survenue, '
                        . 'veuillez vérifier les champs '
                        . 'ou réessayer plus tard.';
                    }
                }
            }

            $view->setVar("toastType", $toastType);
            $view->setVar("toastMessage", $toastMessage);
        }
        $view->setVar("nomActuel", $nomActuel);

        return $view;
    }

    /**
     * Vérifie les champs de la modification d'une salle.
     * Si les champs sont invalides, le message d'erreur est modifié.
     * 
     * @param string $toastMessage message d'erreur à créer
     * @param string $nom nom de la salle
     * @param string $capacite capacité de la salle
     * @param string $nbOrdinateurs le nombre d'ordinateurs de la salle
     * @param string $typeMateriel type de matériel de la salle
     * @return bool true si les champs sont valides, false sinon
     */
    private function areEditedFieldsValid(?string &$toastMessage, string $nom,
        string $capacite, ?string $nbOrdinateurs, ?string $typeMateriel): bool {

        $erreur = true; // cas le plus fréquent

        /* Vérification de validité des champs */
        if (strlen($nom) < 1 || ctype_space($nom)) {
            $toastMessage = "Le nom de la salle ne peut pas être vide.";
        } else if (strlen($nom) > 150) {
            $toastMessage
            = "Le nom de la salle ne peut pas excéder 150 caractères.";
        } else if (!is_numeric($capacite) || $capacite < 0) {
            $toastMessage = "La capacité doit être un nombre positif.";
        } else if ($nbOrdinateurs != "" // champ saisi non vide
                   && (!is_numeric($nbOrdinateurs) || $nbOrdinateurs < 0)) {
            $toastMessage
            = "Le nombre d'ordinateurs doit être un nombre positif.";
        } else if ($typeMateriel != null && ctype_space($typeMateriel)) {
            $toastMessage = "Le type de matériel ne peut pas être vide.";
        } else if ($typeMateriel != null && strlen($typeMateriel) > 150) {
            $toastMessage
            = "Le type de matériel ne peut pas excéder 150 caractères.";
        } else {
            $erreur = false;
        }

        return !$erreur;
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

        $isValidRoom = $this->sallesService->isValidRoomId($pdo, $roomId);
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