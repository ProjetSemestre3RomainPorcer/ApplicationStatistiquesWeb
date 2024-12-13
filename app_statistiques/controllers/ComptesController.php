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

    private ComptesService $comptesService;

    /**
     * Créé un nouveau contrôleur gérant les comptes utilisateurs.
     * @param ComptesService $comptesService le modèle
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
    public function index(PDO $pdo): View {
        // TODO vérification admin

        $vue = new View("views/gestionComptes/consultationUtilisateurs");

        $employeeName = HttpHelper::getParam('employeeName') ?: "";
        $employeeSurname = HttpHelper::getParam('employeeSurname') ?: "";

        /* Récupération des comptes */
        $comptes
        = $this->comptesService->getComptes($pdo, $employeeName, $employeeSurname);
        $vue->setVar("comptes", $comptes);
        
        // FIXME en cas de null : page d'erreur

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
    public function edit(PDO $pdo): View {
        $userId = HttpHelper::getParam("userId");
        $editedArea = HttpHelper::getParam("editedArea");
        
        // TODO isAdmin

        /* Sans d'ID utilisateur, on redirige vers la consultation */
        if ($userId == null) {
            header("Location: index.php?controller=Comptes");
            exit();

        } else if ($editedArea != null) {
            /* Un champ a été modifié */
            return editUserArea($pdo, $userId, $editedArea);

        } else {
            /* Affichage de la page de modification */
            $vue = new View("views/gestionComptes/modificationUtilisateur");

            /* Récupération des informations de l'utilisateur */
            try {
                $infosUtilisateur
                = $this->comptesService
                       ->getInformationsUtilisateur($pdo, $userId)
                       ->fetch();

                /* Ajout du champ userId du $_GET */
                $vue->setVar("userId", $userId);

                /* Ajout des champs au $_POST pour la vue */
                $vue->setVar("name", HttpHelper::getParam("name")
                                     ?: $infosUtilisateur["nom"]);
                $vue->setVar("surname", HttpHelper::getParam("surname")
                                        ?: $infosUtilisateur["prenom"]);
                $vue->setVar("phone_number", HttpHelper::getParam("phone_number")
                                             ?: $infosUtilisateur["telephone"]);
                $vue->setVar("login", HttpHelper::getParam("login")
                                      ?: $infosUtilisateur["login"]);
                $vue->setVar("password", HttpHelper::getParam("password")
                                         ?: $infosUtilisateur["password"]);
                $vue->setVar("role_id", HttpHelper::getParam("role_id")
                                        ?: $infosUtilisateur["roleUtilisateur"]);
                $vue->setVar("current_role", $infosUtilisateur["nomRole"]);
            } catch (PDOException $userNotFound) {
                // TODO erreur requête : utilisateur n'existe pas
            }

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

            return $vue;
        }
    }

    /**
     * Modifie un ou des champs d'un utilisateur.
     * <br>
     * Il peut s'agir d'un champ dangereux ('login', 'password' ou
     * 'role') ou bien d'un ou plusieurs champs d'informations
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
        
        // Informations personnelles
        $name = HttpHelper::getParam("name");
        $surname = HttpHelper::getParam("surname");
        $phone_number = HttpHelper::getParam("phone_number");
        // Zone de danger
        $login = HttpHelper::getParam("login");
        $password = HttpHelper::getParam("password");
        $role_id = HttpHelper::getParam("role_id");

        if ($editedArea == "personal_information") {
            // TODO saisies invalides

            // TODO requête SQL avec htmlspecialchars_decode

            // TODO message succès / échec
        } else if ($editedArea == "login") {
            // TODO saisie invalide

            // TODO

            // TODO message succès / échec
        } else if ($editedArea == "password") {
            // TODO saisie invalide

            // TODO

            // TODO message succès / échec
        } else if ($editedArea == "role_id") {
            // TODO saisie invalide

            // TODO

            // TODO message succès / échec
        } else {
            // TODO erreur champ inconnu
        }
    }
}