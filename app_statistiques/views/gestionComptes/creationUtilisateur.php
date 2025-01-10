<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Création Utilisateur</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/creation.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Scripts JS -->
        <script src="/app_statistiques/views/scripts/gestionErreurCreation.js" defer></script>
    </head>

    <body>
        <!-- Affichage de la barre de navigation -->
        <?php include "views/components/header.php";?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>
        
        <div class="container">
            <div class="row">
                <h1 class="mb-4">Création d'un utilisateur</h1>
                
                <!-- Zone de création de l'utilisateur -->
                <form class="zoneFormulaire" method="POST"
                        action="index.php?controller=Comptes&action=creer">

                    <!-- Permet de vérifier s'il s'agit du 1er lancement de la page ou de l'envoi du formulaire -->
                    <input type="text" name="creation" value="creationLancee" hidden />
                    <a class="btn btn-dark ms-3 mb-3" href="index.php?controller=Comptes">
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour
                    </a>

                    <div class="row p-3"> <!-- Champs de saisie -->
                        <!-- Informations personnelles -->
                        <h2>Informations personnelles</h2>
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="name">Nom</label><br>
                            <input class="form-control col-12" type='text'
                                    name="lastname" id="lastname"
                                    value='<?= isset($nom) ? htmlspecialchars($nom) : ""; ?>' 
                                    placeholder='ex: Dupont'
                                    maxlength="50" required>

                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="lastnameError">
                                <?php if (isset($nom) && $nom == null) {
                                    echo 'Le nom ne doit pas être vide'; 
                                } else if (isset($nom) && strlen($nom) > 50) {
                                    echo 'Le nom ne doit pas dépasser 50 caractères';
                                }?>
                            </p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="firstname">Prénom</label><br>
                            <input class="form-control col-12" type="text" 
                                    name="firstname" id="firstname"
                                    value="<?= isset($prenom) ? htmlspecialchars($prenom) : ""; ?>" 
                                    placeholder="ex: Jean"
                                    maxlength="50" required>
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="firstnameError">
                            <?php if (isset($prenom) && $prenom == null) {
                                    echo 'Le prénom ne doit pas être vide'; 
                                } else if (isset($prenom) && strlen($prenom) > 50) {
                                    echo 'Le prénom ne doit pas dépasser 50 caractères';
                                }?>
                            </p>       
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-5">
                            <label for="phone">N° de Téléphone</label><br>
                            <input class="form-control col-12" type="text" 
                                    name="phone" id="phone"
                                    value="<?= isset($tel) ? htmlspecialchars($tel) : ""; ?>" 
                                    placeholder="ex: 1234"
                                    maxlength="4">
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="phoneError">
                            <?php if (isset($tel) && !preg_match('/^[0-9]{4}$/', $tel)) {
                                    echo 'Le numéro de téléphone doit avoir 4 chiffres'; 
                            } ?>
                            </p>
                        </div>

                        <!-- Informations de connexion -->
                        <h2>Informations de connexion</h2>
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="login">Identifiant</label><br>
                            <input type="text" class="form-control col-12" 
                                    name="login" id="login"
                                    value="<?= isset($login) ? htmlspecialchars($login) : ""; ?>" 
                                    placeholder="ex: jdupont"
                                    required>
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="loginError">
                                <?php if (isset($login) && $login == null) {
                                    echo 'Le login ne doit pas être vide'; 
                                } ?>
                            </p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none mb-5">
                            <label for="password">Mot de passe</label><br>
                            <input type="password" class="form-control col-12" 
                                    name="password" id="password"
                                    value="<?= isset($pwd) ? htmlspecialchars($pwd) : ""; ?>" 
                                    placeholder="Entrez le mot de passe"
                                    required>
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="passwordError">
                                <?php if (isset($pwd) && $pwd == null) {
                                    echo 'Le mot de passe ne doit pas être vide'; 
                                } ?>
                            </p>
                        </div>

                        <!-- Liste des rôles -->
                        <h2>Catégorie</h2>
                        <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-5 mb-lg-1">
                            <select name="role" id="role" class="form-select col-12" required>
                                <?php while ($listeRole = $roles->fetch()) {
                                    echo '<option value="' . $listeRole['id'] . '"';

                                    /* Sélection de la précédente valeur, ou USER par défaut */
                                    if (!isset($role) && $listeRole['id'] == "2"
                                        || isset($role) && $role == null && $listeRole['id'] == "2"
                                        || isset($role) && $listeRole['id'] == $role) {
                                        echo ' selected ';
                                    }
                                    echo ' >';
                                    echo $listeRole['nomRole'];
                                    echo '</option>';
                                } ?> 
                            </select>
                        </div>

                        <!-- Bouton de validation/annulation -->
                        <div class="col-12 d-flex flex-row-reverse">
                            <button type="submit" name="create"
                                    class="btn btn-primary order-1 order-md-1 col-12 col-md-4 col-lg-3">
                                Créer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </body>
</html>
