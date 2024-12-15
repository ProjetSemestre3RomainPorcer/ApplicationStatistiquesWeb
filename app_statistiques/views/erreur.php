<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Erreur</title>

        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/erreur.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    </head>

    <body>
        <?php include 'components/header.php'; ?>

        <div class="container error-content">
            <div class="row ms-4">
                <h1 class="col-12"><?= $nomErreur ?></h1> <!--Serveur indisponible-->
                <div class="col-lg-4 col-md-5 col-sm-7 mt-2">
                    <img src="static/images/erreur.png" alt="image_erreur">
                </div>
                <div class="col-lg-8 col-md-7 col-sm-5 mt-5">
                    <div class="col-12">
                        Une erreur est survenue lors de l'utilisation du site. 
                        <br>Veuillez réessayer plus tard. 
                        <br>Nous somme désolés pour la gêne occasionnée, merci 
                            de votre compréhension !
                    </div>
                    <p class="col-12 msg-erreur mt-3">
                        Erreur <?= $codeErreur?> - <?= $nomErreur ?>
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>