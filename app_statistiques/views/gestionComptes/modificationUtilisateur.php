<?php
    $urlController = "index.php?controller=Comptes&action=edit";
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title>
            <?= $_ENV["nomApplication"] ?> - Utilisateurs - Modification
        </title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/modification.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Scripts JS -->
        <script src="/app_statistiques/views/scripts/gestionModals.js" defer></script> 
        <script src="/app_statistiques/views/scripts/showHidePassword.js" defer></script>

    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <!-- Pop-up pour confirmer la modification des champs critiques -->
        <?php include 'views/components/modal.php'; ?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>

        <div class="container">
            <div class="zoneFormulaire">
                <a class="btn btn-dark" href="index.php?controller=Comptes">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour
                </a>

                <!-- Titre de la page -->
                <h1 class="col-12 mt-4 mb-4 mb-md-5">
                    Modification de
                    <?= htmlspecialchars($current_name) ?> 
                    <?= htmlspecialchars($current_surname) ?>
                </h1>

                <!-- Modification d'informations personnelles -->
                <h2>Informations personnelles</h2>
                
                <form action="<?= $urlController ?>&userId=<?= $userId ?>"
                      method="POST" class="d-flex flex-column gap-2">

                    <input type="text" name="editedArea"
                           value="personal_information" hidden>

                    <div> <!-- Prénom -->
                        <label for="name">Prénom</label>
                        <input type="text" id="name" name="name" class="form-control"
                               value="<?= htmlspecialchars($name) ?>" 
                               maxlength="50" required>
                    </div>
                    <div> <!-- Nom -->
                        <label for="surname">Nom</label>
                        <input type="text" id="surname" name="surname" class="form-control"
                               value="<?= htmlspecialchars($surname) ?>" 
                               maxlength="50" required>
                    </div>
                    <div> <!-- Téléphone -->
                        <label for="phone_number">Téléphone</label>
                        <input type="text" id="phone_number"
                               name="phone_number" class="form-control"
                               value="<?= htmlspecialchars($phone_number) ?>" maxlength="4" 
                               placeholder="Exemple : 0000">
                    </div>

                    <button class="btn btn-primary mt-3" type="submit">
                        Enregistrer les modifications
                    </button>
                </form>

                <!-- Modification d'informations de connexion (danger) -->
                <h2 class="mt-5">Informations de connexion</h2>
                
                <div class="dangerZone d-flex flex-column gap-4">
                    <!-- Identifiant -->
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <label for="loginField">Identifiant</label>
                                <!-- Identifiant actuel -->
                                <p class="mb-0 sub-label login-collapse collapse show">
                                    Actuellement :
                                    <?= htmlspecialchars($current_login) ?>
                                </p>
                            </div>
                            <!-- Bouton pour ouvrir la modification -->
                            <div class="btn btn-danger"
                                data-bs-toggle="collapse"
                                data-bs-target=".login-collapse">
                                Modifier l'identifiant
                            </div>
                        </div>

                        <!-- Modification affichée quand demandée -->
                        <div class="collapse mt-1 d-flex gap-3 login-collapse">
                            <input id="loginArea" type="text"
                                   name="editedArea" value="login" hidden>

                            <input id="loginField" type="text" name="login" class="form-control"
                                   value="<?= htmlspecialchars($login) ?>" required maxlength="50">
                            
                            <!-- Bouton pour afficher la pop-up de confirmation -->
                            <button type="submit" 
                                    class="btn btn-danger btn-validerDanger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal"
                                    data-bs-action="<?= $urlController ?>&userId=<?= $userId ?>"
                                    data-bs-title="Êtes-vous sûr de vouloir modifier l'identifiant ?"
                                    data-bs-description="<?= "Vous êtes sur le point de modifier" 
                                                              . " l'identifiant de connexion de " 
                                                              . htmlspecialchars($current_name) . " "
                                                              . htmlspecialchars($current_surname)
                                                              . ". Cette action est irréversible." ?>"
                                    data-bs-data='{"login": "loginField", "editedArea": "loginArea"}'>
                                Valider
                            </button>
                        </div>
                    </div>
                    
                    <!-- Mot de passe -->
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <label for="passwordField">Mot de passe</label>
                            <!-- Bouton pour ouvrir la modification -->
                            <div class="btn btn-danger"
                                 data-bs-toggle="collapse" data-bs-target="#password">
                                Modifier le mot de passe
                            </div>
                        </div>

                        <!-- Modification affichée quand demandée -->
                        <div class="collapse mt-1 d-flex gap-3" id="password">
                            <input id="passwordArea" type="text"
                                   name="editedArea" value="password" hidden>

                            <input id="passwordField" type="password" name="password" 
                                   class="form-control" required>
                            <span class="input-group-btn">
                                <button class="btn btn-default reveal" type="button" id="password-eye"><i id="eye-icon" class="fa fa-eye-slash" aria-hidden="true"></i></button>
                            </span>   
                            
                            <!-- Bouton pour afficher la pop-up de confirmation -->
                            <button type="submit" 
                                    class="btn btn-danger btn-validerDanger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal"
                                    data-bs-action="<?= $urlController ?>&userId=<?= $userId ?>"
                                    data-bs-title="Êtes-vous sûr de vouloir modifier le mot de passe ?"
                                    data-bs-description="<?= "Vous êtes sur le point de modifier" 
                                                             . " le mot de passe de " 
                                                             . htmlspecialchars($current_name) . " "
                                                             . htmlspecialchars($current_surname)
                                                             . ". Cette action est irréversible." ?>"
                                    data-bs-data='{"password": "passwordField", "editedArea": "passwordArea"}'>
                                Valider
                            </button>
                        </div>
                    </div>
                    
                    <!-- Rôle de l'utilisateur (administrateur, etc.) -->
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <label for="roleField">Rôle</label>
                                <!-- Rôle actuel -->
                                <p class="mb-0 sub-label role-id-collapse collapse show">
                                    Actuellement :
                                    <?= htmlspecialchars($current_role) ?>
                                </p>
                            </div>
                            <!-- Bouton pour ouvrir la modification -->
                            <div class="btn btn-danger"
                                 data-bs-toggle="collapse"
                                 data-bs-target=".role-id-collapse">
                                Modifier le rôle
                            </div>
                        </div>

                        <!-- Modification affichée quand demandée -->
                        <div class="collapse role-id-collapse mt-1 d-flex gap-3">
                            <input id="roleArea" type="text" name="editedArea"
                                   value="roleUtilisateur" hidden>

                            <!-- Liste des rôles -->
                            <select id="roleField" name="roleUtilisateur" 
                                    class="form-select">
                                <?php foreach ($roles as $role) {
                                    echo "<option value='";
                                    echo htmlspecialchars($role["id"]) . "'";
                                    if ($role_id == $role["id"]) {
                                        echo " selected";
                                    }
                                    echo ">" . htmlspecialchars($role["nomRole"]);
                                    echo "</option>";
                                } ?>
                            </select>
                            
                            <!-- Bouton pour afficher la pop-up de confirmation -->
                            <button type="submit" 
                                    class="btn btn-danger btn-validerDanger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal"
                                    data-bs-action="<?= $urlController ?>&userId=<?= $userId ?>"
                                    data-bs-title="Êtes-vous sûr de vouloir modifier le rôle ?"
                                    data-bs-description="<?= "Vous êtes sur le point de modifier" 
                                                             . " le rôle de " 
                                                             . htmlspecialchars($current_name) . " "
                                                             . htmlspecialchars($current_surname)
                                                             . ". Cette action est irréversible et"
                                                             . " modifiera ses permissions." ?>"
                                    data-bs-data='{"roleUtilisateur": "roleField", "editedArea": "roleArea"}'>
                                Valider
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include 'views/components/footer.php'; ?>
    </body>
</html>