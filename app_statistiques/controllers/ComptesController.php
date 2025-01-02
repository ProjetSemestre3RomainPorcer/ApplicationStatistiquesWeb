<?php
namespace controllers;

use PDO;
use PDOException;
use services\ComptesService;
use yasmf\HttpHelper;
use yasmf\View;

/**
 * Contrôleur gérant la consultation, l'ajout, la modification et
 * la suppression de comptes utilisateurs.
 * 
 * @autor Groupe S3
 */
class ComptesController {

    private ?ComptesService $comptesService;

    /**
     * Créé un nouveau contrôleur gérant les comptes utilisateurs.
     * @param ComptesService $comptesService le modèle associé au contrôleur 
     */
    public function __construct(ComptesService $comptesService) {
        $this->comptesService = $comptesService;
    }

    /**
     * Action par défaut pour afficher la page de consultation
     * des comptes utilisateurs.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de consultation
     */
    public function index(PDO $pdo = null): View {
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
        /* Affichage d'erreur si utilisateur non administrateur */
        if (!AuthentificationController::isUserAdmin()) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "403");
            $view->setVar("nomErreur", "Permissions d'administrateur manquantes");
            return $view;
        }

        $vue = new View("views/gestionComptes/consultationUtilisateurs");

        $employeeName = HttpHelper::getParam('employeeName') ?: "";
        $employeeSurname = HttpHelper::getParam('employeeSurname') ?: "";

        /* Récupération des comptes */
        $comptes
        = $this->comptesService
               ->getComptes($pdo, $employeeName, $employeeSurname);
        $vue->setVar("comptes", $comptes);
        
        /* Affichage d'erreur en cas d'erreur dans l'exécution de la requête */
        if ($comptes == null) {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "500");
            $view->setVar("nomErreur", "Erreur interne à la base de données");
            return $view;
        }

        return $vue;
    }

    /**
     * Suppression des filtres de la consultation des utilisateurs.
     * 
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la page de consultation des utilisateurs
     */
    public function viderFiltres(PDO $pdo): View {
        /* Suppression des filtres */
        $_POST["employeeName"] = null;
        $_POST["employeeSurname"] = null;

        /* Récupération de la vue */
        return $this->index($pdo);
    }

    /**
     * Action pour modifier le compte d'un utilisateur.
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @return View la vue de la page de consultation
     */
    public function edit(PDO $pdo = null): View {
        $userId = HttpHelper::getParam("userId");
        $editedArea = HttpHelper::getParam("editedArea");
        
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

        /* Sans ID utilisateur, on redirige vers la consultation */
        if ($userId == null) {
            header("Location: index.php?controller=Comptes");
            exit();

        } else if ($editedArea != null) { // Un champ a été modifié
            /* 
             * L'administrateur ne peut pas s'enlever les 
             * permissions administrateur.
             */
            if ($editedArea == "roleUtilisateur" && $userId == $_SESSION["id"]) {
                $view = $this->showEditingUserPage($pdo, $userId);
                $view->setVar('toastType', 'error');
                $view->setVar('toastMessage', 
                              'Vous ne pouvez pas modifier votre propre rôle.');
            } else {
                $view = $this->editUserArea($pdo, $userId, $editedArea); 
            }
        } else {
            /* Affichage de la page de modification */
            $view = $this->showEditingUserPage($pdo, $userId);
        }
        return $view;
    }

    /**
     * Renvoie la page de modification d'un utilisateur.
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $userId l'identifiant de l'utilisateur
     * @return View la vue récupérée
     */
    private function showEditingUserPage(PDO $pdo, string $userId): View {
        $vue = new View("views/gestionComptes/modificationUtilisateur");

        /* Récupération des informations de l'utilisateur */
        $infosUtilisateur = $this->comptesService
                                 ->getInformationsUtilisateur($pdo, $userId);

        if ($infosUtilisateur != null) { // pas d'erreur de base de données
            $infosUtilisateur = $infosUtilisateur->fetch();
        }
        
        if ($infosUtilisateur != null // pas d'erreur de base de données
            && $infosUtilisateur /* utilisateur trouvé */) {
            /* Ajout du champ userId du $_GET */
            $vue->setVar("userId", $userId);

            /* 
             * Récupération des champs du $_POST ou des informations 
             * de l'utilisateur pour la vue
             */
            $vue->setVar("name", HttpHelper::getParam("name")
                                 ?: $infosUtilisateur["prenom"]);
            $vue->setVar("surname", HttpHelper::getParam("surname")
                                    ?: $infosUtilisateur["nom"]);
            $vue->setVar("phone_number", HttpHelper::getParam("phone_number")
                                         ?: $infosUtilisateur["telephone"]);
            $vue->setVar("login", HttpHelper::getParam("login")
                                  ?: $infosUtilisateur["login"]);
            $vue->setVar("role_id", HttpHelper::getParam("role_id")
                                    ?: $infosUtilisateur["roleUtilisateur"]);

            /* Champs permanents (anciennes valeures) */
            $vue->setVar("current_name", $infosUtilisateur["prenom"]);
            $vue->setVar("current_surname", $infosUtilisateur["nom"]);
            $vue->setVar("current_login", $infosUtilisateur["login"]);
            $vue->setVar("current_role", $infosUtilisateur["nomRole"]);

            /*
             * Récupération de la liste des rôles en tableau
             * pour limiter les erreurs
             */
            $roles = [];
            $roles_stmt = $this->comptesService->getRolesUtilisateur($pdo);
            if ($roles_stmt != null) { // pas d'erreur
                while ($role = $roles_stmt->fetch()) {
                    $roles[] = $role;
                }
            }
            
            $vue->setVar("roles", $roles); // passage des rôles à la vue
        } else {
            $vue = new View("views/erreur");
            $vue->setVar("codeErreur", "404");
            $vue->setVar("nomErreur", "Utilisateur introuvable");
            return $vue;
        }

        return $vue;
    }

    /**
     * Modifie un ou des champs d'un utilisateur.
     * <br>
     * Il peut s'agir d'un champ dangereux ('login', 'password' ou
     * 'roleUtilisateur') ou bien d'un ou plusieurs champs d'informations
     * personnelles ('surname', 'name', ou 'phone_number').
     *
     * @param PDO $pdo l'objet PDO lié à la base de données
     * @param string $userId l'identifiant de l'employé à modifier
     * @param string $editedArea le champ ou la zone modifiée
     * @return View la vue de modification avec un message d'erreur
     *         ou de succès de la modification
     */
    private function editUserArea(PDO $pdo,
                                  string $userId, string $editedArea): View {
        
        $toastType = 'error'; // majorité de toasts d'erreur
        if ($editedArea == "personal_information") {
            // Informations personnelles
            $name = HttpHelper::getParam("name");
            $surname = HttpHelper::getParam("surname");
            $phone_number = HttpHelper::getParam("phone_number");
            if ($phone_number == "") {
                $phone_number = null;
            }
            
            /* Vérification des champs */
            if (strlen($name) < 1 || ctype_space($name)) {
                $toastMessage = 'Impossible d\'enregistrer un prénom vide.';
            } else if (strlen($name) > 50) {
                $toastMessage = 'Impossible d\'enregistrer un prénom de ' 
                                . 'plus de 50 caractères.';
            } else if (strlen($surname) < 1 || ctype_space($surname)) {
                $toastMessage = 'Impossible d\'enregistrer un nom vide.';
            } else if (strlen($surname) > 50) {
                $toastMessage = 'Impossible d\'enregistrer un nom de ' 
                                . 'plus de 50 caractères.';
            } else if (($phone_number != null
                        && !is_numeric($phone_number))
                       || ($phone_number != null
                           && strlen($phone_number) != 4)) {

                $toastMessage = 'Le numéro de téléphone d\'un employé doit être' 
                                . ' sur 4 chiffres (ex : 0666).';
            } else { // champs valides

                /* Modification de l'utilisateur */
                $succes_modification
                = $this->comptesService
                       ->updateInformationsPersonne($pdo, $userId, $surname,
                                                    $name, $phone_number);
            }
        } else if ($editedArea == "login"
                   || $editedArea == "password"
                   || $editedArea == "roleUtilisateur") {

            $field = HttpHelper::getParam($editedArea); // champ à modifier
            /* Vérification du champ */
            if (strlen($field) < 1 || ctype_space($field)) {
                $toastMessage = 'Impossible d\'enregistrer un identifiant ou '
                                . 'un mot de passe vide.';
            } else {
                $succes_modification
                = $this->comptesService
                       ->updateChampUtilisateur($pdo, $userId,
                                                $editedArea, $field);
            }
        } else {
            $view = new View("views/erreur");
            $view->setVar("codeErreur", "400");
            $view->setVar("nomErreur", "Modification invalide");
            return $view;
        }

        /* Message du succès ou d'erreur de la modification */
        if (isset($succes_modification) // requête effectuée
            && ($editedArea == "personal_information" 
                || $editedArea == "login"
                || $editedArea == "password" 
                || $editedArea == "roleUtilisateur")) {
                    
            if ($succes_modification) {
                /* Message de succès */
                $toastType = 'success';
                $toastMessage = 'Les modifications ont été enregistrées.';
                
                /* Actualisation de la session si l'utilisateur se modifie */
                if ($userId == $_SESSION["id"]
                    && $editedArea == "personal_information") {

                    $_SESSION["surname"] = HttpHelper::getParam("surname");
                    $_SESSION["name"] = HttpHelper::getParam("name");
                }
            } else {
                $toastMessage = 'Une erreur est survenue, '
                                . 'veuillez vérifier les champs '
                                . 'ou réessayer plus tard.';
            }
        }

        // Affichage de la page de modification
        $view = $this->showEditingUserPage($pdo, $userId);
        $view->setVar('toastType', $toastType);
        $view->setVar('toastMessage', $toastMessage);
        return $view;
    }
    
    /**
     * Supprime un utilisateur de la base de données.
     * 
     * @param mixed $pdo l'objet pdo lié avec la base de donnée
     * @return View la vue à transmettre
     */
    public function deleteUser(PDO $pdo = null) {
        $userId = HttpHelper::getParam(name: "userId") ?: "";

        /* Récupération des données */
        if ($pdo != null) {
            $doesUserDontExists
            = !$this->comptesService->doesUserExists($pdo, $userId);

            $hasReservation
            = $this->comptesService->hasReservation($pdo, $userId);
        }

        /* Affichage d'erreur si base de données inaccessible */
        if ($pdo == null
            || $doesUserDontExists === null || $hasReservation === null) {

            $vue = new View("views/erreur");
            $vue->setVar("codeErreur", "503");
            $vue->setVar("nomErreur", "Base de données inaccessible");
            return $vue;
        }

        session_start();

        $toastType = "error"; // erreur dans la plupart des conditions
        if ($doesUserDontExists) { // utilisateur inexistant
            $vue = $this->index($pdo);
            $toastMessage = "L'utilisateur n'existe pas ou a déjà été supprimé.";

        } else if ($userId == $_SESSION["id"]) {
            // L'utilisateur connecté tente de supprimer son compte
            $vue = $this->index($pdo);
            $toastMessage = "Vous ne pouvez pas supprimer votre propre compte.";

        } else if ($hasReservation) { 
            // On ne peut pas supprimer l'utilisateur s'il a des réservations 
            $vue = $this->index($pdo);
            $toastMessage = "L'utilisateur ne peut pas être supprimé car il "
                            . "a des réservations à son nom.";

        } else { // utilisateur existant sans aucune réservation            
            /* Suppression d'un utilisateur */
            $isOk = $this->comptesService->deleteCompte($pdo, $userId);
            
            $vue = $this->index($pdo);
            if ($isOk) {
                $toastType = "success";
                $toastMessage = "La suppression de l'utilisateur s'est "
                                . "effectuée avec succès.";
            } else {
                $toastMessage = "La suppression a échoué, veuillez "
                                . "réessayer plus tard.";
            }
        }

        /* Renvoi de la vue initiale */
        $vue->setVar("toastType", $toastType);
        $vue->setVar("toastMessage", $toastMessage);
        return $vue;
    }

    /**
     * Action pour afficher la page de création d'un utilisateur
     * ou créer un utilisateur.
     * 
     * @param PDO $pdo la connexion à la base de données
     * @return View la vue de la création d'un utilisateur
     */
    public function creer(PDO $pdo): View {
        if ($pdo != null) {
            /* Récupération des rôles */
            $roles = $this->comptesService->getRolesUtilisateur($pdo);
        }

        /* Affichage d'erreur si base de données innaccessible */
        if ($pdo == null || $roles == null) {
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

        $view = new View("views/gestionComptes/creationUtilisateur");

        /* Récupération des paramètres HTTP */
        $nom = HttpHelper::getParam("lastname");
        $prenom = HttpHelper::getParam("firstname");
        $telephone = HttpHelper::getParam("phone") ?: null;
        $login = HttpHelper::getParam("login");
        $pwd = HttpHelper::getParam("password");
        $role = HttpHelper::getParam("role");

        if ($nom !== null || $prenom !== null 
            || $login !== null || $pwd !== null || $role !== null) { // création
            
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
            $view->setVar('roles', $roles);
            $view->setVar('nom', $nom);
            $view->setVar('prenom', $prenom);
            $view->setVar('tel', $telephone);
            $view->setVar('login', $login);
            $view->setVar('pwd', $pwd);
            $view->setVar('role', $role);
            $view->setVar("toastType", $toastType);
            $view->setVar("toastMessage", $toastMessage);
        }

        return $view;
    }
}