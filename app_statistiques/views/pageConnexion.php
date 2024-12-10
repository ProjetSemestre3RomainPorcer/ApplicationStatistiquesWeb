


<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title>Page de connexion</title>

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        
        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/styleConnexion.css">

    </head>
    <body>
        <?php include("components/header.php"); ?>
        <div class="main container-fluid">
            <form class="connexion-zone row" method="POST" action="index.php?controller=Authentification">
                <div class="col-12 alignment">
                    <h1>Connexion</h1>
                </div>
                <div class="col-12 alignment">
                    <label for=""><h2>Identifiant</h2></label>
                    <input type="text" class="form-control" name= "login" value="<?php echo $login ?>">
                </div>
                <div class="col-12 alignment">
                    <label for=""><h2>Mot de passe</h2></label>
                    <input type="password" class="form-control" name= "password">
                </div>
                <div class="col-12 alignment">
                    <button class="btn-connexion" type="submit">Se connecter</button>
                </div>
            </form>
            <br>
            <br>
        </div>
        <?php include("components/footer.php"); ?>
    </body>
</html>