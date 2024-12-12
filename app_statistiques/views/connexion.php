<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Page de connexion</title>

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">

        
        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/styleConnexion.css">

    </head>
    <body>
        <?php include("components/header.php"); ?>
        <div class="main container-fluid">
            <form class="connexion-zone row" method="POST" 
                  action="index.php?controller=Authentification">

                <div class="col-12 alignment">
                    <h1>Connexion</h1>
                    <p class="text-error">
                        <?php
                            if ($erreur != null) { 
                                echo '<i class="fa-solid fa-triangle-exclamation"></i> ';
                                echo $erreur;
                            }
                        ?>
                    </p>
                </div>
                <div class="col-12 alignment">
                    <label for="login">
                        <h2>Identifiant</h2>
                    </label>
                    <div class="user-input">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" class="form-control" id="login" 
                               name="login" 
                               value="<?= htmlspecialchars($login) ?>">
                    </div>
                </div>
                <div class="col-12 alignment">
                    <label for="password">
                        <h2>Mot de passe</h2>
                    </label>
                    <div class="user-input">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" class="form-control " 
                               id="password" name="password">
                    </div>
                </div>
                <div class="col-12 alignment">
                    <button class="btn-connexion" type="submit">
                        Se connecter
                    </button>
                </div>
            </form>
            <br>
            <br>
        </div>
        <?php include("components/footer.php"); ?>
    </body>
</html>