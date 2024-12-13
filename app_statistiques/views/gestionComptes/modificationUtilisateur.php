<?php
    use yasmf\HttpHelper;

    $urlController = "index.php?controller=Comptes&action=edit";

    // Informations personnelles
    $name = HttpHelper::getParam("name");
    $surname = HttpHelper::getParam("surname");
    $phone_number = HttpHelper::getParam("phone_number");
    // Zone de danger
    $login = HttpHelper::getParam("login");
    $password = HttpHelper::getParam("password");
    $role_id = HttpHelper::getParam("role_id");
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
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
    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <div class="container">
            <div class="zoneFormulaire">
                <a class="btn btn-dark" href="index.php?controller=Comptes">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour
                </a>

                <!-- Titre de la page -->
                <h1 class="col-12 mt-4 mb-4 mb-md-5">
                    Modification de
                    <?= htmlspecialchars($surname) . " " . htmlspecialchars($name) ?>
                </h1>

                <!-- Modification d'informations personnelles -->
                <h2>Informations personnelles</h2>
                
                <form action="<?= $urlController ?>&userId=<?= HttpHelper::getParam("userId") ?>"
                      method="POST" class="d-flex flex-column gap-2">

                    <div> <!-- Prénom -->
                        <label for="surname">Prénom</label>
                        <input type="text" name="surname" class="form-control"
                            value="<?= htmlspecialchars($surname) ?>" required>
                    </div>
                    <div> <!-- Nom -->
                        <label for="name">Nom</label>
                        <input type="text" name="name" class="form-control"
                            value="<?= htmlspecialchars($name) ?>" required>
                    </div>
                    <div> <!-- Téléphone -->
                        <label for="name">Téléphone</label>
                        <input type="text" name="phone_number" class="form-control"
                               value="<?= htmlspecialchars($phone_number) ?>"
                               placeholder="Exemple : 0000">
                    </div>

                    <button class="btn btn-primary mt-3" type="submit">
                        Enregistrer les modifications
                    </button>
                </form>

                <!-- Modification d'informations de connexion (danger) -->
                <h2 class="mt-4">Informations de connexion</h2>
            </div>
        </div>

        <!-- TODO footer -->
    </body>
</html>