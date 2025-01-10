<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Connexion</title>

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        
        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/connexion.css">

        <script src="/app_statistiques/views/scripts/showHidePassword.js" defer></script>
    </head>

    <body>
        <?php include "components/header.php"; ?>

        <div class="main container-fluid">
            <form class="connexion-zone row" method="POST" 
                  action="index.php?controller=Authentification">

                <div class="col-12 d-flex flex-column align-items-center">
                    <h1>Connexion</h1>
                    <!-- Message d'identifiants incorrects -->
                    <?php if (isset($erreur) && $erreur != null) { 
                        echo '<p class="text-error">';
                        echo '    <i class="fa-solid fa-triangle-exclamation"></i> ';
                        echo $erreur;
                        echo '</p>';
                    } ?>
                </div>

                <!-- Identifiant -->
                <div class="col-12 d-flex flex-column align-items-center">
                    <label for="login">
                        <h2>Identifiant</h2>
                    </label>

                    <div class="user-input">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" class="form-control login-input" id="login" 
                               name="login" 
                               placeholder="Entrez votre identifiant"
                               value="<?= isset($login) ? htmlspecialchars($login) : "" ?>">
                    </div>
                </div>

                <!-- Mot de passe -->
                <div class="col-12 d-flex flex-column align-items-center">
                    <label for="passwordField">
                        <h2>Mot de passe</h2>
                    </label>

                    <div class="user-input">
                        <i class="fa-solid fa-lock"></i>
                        <div class="password-group">
                            <input type="password" class="form-control pwd" 
                                id="passwordField" name="password"
                                placeholder="Entrez votre mot de passe">
                            <span class="input-group-btn">
                                <button class="btn btn-default reveal" type="button" id="password-eye"><i id="eye-icon" class="fa fa-eye-slash" aria-hidden="true"></i></button>
                            </span>   
                        </div>
                    </div>
                </div>

                <!-- Bouton de validation -->
                <div class="col-12 d-flex flex-column align-items-center">
                    <button class="btn btn-primary" type="submit">
                        Se connecter
                    </button>
                </div>
            </form>
        </div>

        <?php include "components/simpleFooter.php"; ?>
    </body>
</html>