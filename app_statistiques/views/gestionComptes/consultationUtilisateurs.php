<?php
    use yasmf\HttpHelper;

    $urlController = "index.php?controller=Comptes";

    /* Filtres de la recherche */
    $employeeName = HttpHelper::getParam('employeeName');
    $employeeSurname = HttpHelper::getParam('employeeSurname');
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Utilisateurs</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/consultations.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Scripts JS pour la gestion des pop-up -->
        <script src="/app_statistiques/views/scripts/gestionModals.js" defer></script>
    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <!-- Pop-up pour confirmer la suppression d'un utilisateur -->
        <?php include 'views/components/modal.php'; ?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>

        <div class="container">
            <!-- Titre de la page -->
            <h1 class="col-12">Consultation des utilisateurs</h1>

            <!-- Bouton d'accès à l'ajout de comptes -->
            <div class="col-12 mt-4 mt-sm-5">
                <a href="index.php?controller=Comptes&action=creer"
                   class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Créer un compte
                </a>
            </div>

            <div class="row mt-4">
                <!-- Formulaire des filtres -->
                <form class="d-flex flex-column flex-lg-row flex-md-wrap flex-lg-nowrap gap-4 gap-xl-5"
                      action="<?= $urlController ?>" method="POST">

                    <div>
                        <label for="surname-filter" class="me-3 me-sm-2">Nom :</label>
                        <input type="text" name="employeeSurname" id="surname-filter"
                               placeholder="ex: Doe" class="form-control"
                               value="<?= $employeeSurname
                                          ? htmlspecialchars($employeeSurname) : "" ?>">
                    </div>

                    <div>
                        <label for="name-filter" class="me-2">Prénom :</label>
                        <input type="text" name="employeeName" id="name-filter"
                               placeholder="ex: John" class="form-control"
                               value="<?= $employeeName
                                          ? htmlspecialchars($employeeName) : "" ?>">
                    </div>

                    <!-- Bouton d'actions sur les filtres -->
                    <div class="d-flex flex-row gap-3 align-content-center ml-0 ml-md-2 mb-5">
                        <div>
                            <label></label> <!-- Label vide pour alignement -->
                            <button type="submit" class="btn btn-primary">Appliquer</button>
                        </div>
                        <div>
                            <label></label> <!-- Label vide pour alignement -->
                            <a class="btn btn-secondary"
                               href="<?= $urlController ?>&action=viderFiltres">
                                Supprimer les filtres
                            </a>
                        </div>
                    </div>
                </form>

                <table class="table table-bordered mt-2 mt-md-3">
                    <!-- En-tête du tableau -->
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>N° de téléphone</th>
                            <th>Identifiant de connexion</th>
                            <th>Rôle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <!-- Données -->
                    <tbody class="table-group-divider">
                        <?php try {
                            while ($compte = $comptes->fetch()) {
                                $nom = htmlspecialchars($compte["nom"]);
                                $prenom = htmlspecialchars($compte["prenom"]); 
                                ?>

                                <tr>
                                    <td><?= $nom ?></td>
                                    <td><?= $prenom ?></td>
                                    <td>
                                        <?= $compte["telephone"]
                                            ? htmlspecialchars($compte["telephone"]) : ""
                                        ?>
                                    </td>
                                    <td><?= htmlspecialchars($compte["login"]) ?></td>
                                    <td><?= htmlspecialchars($compte["nomRole"]) ?></td>

                                    <!-- Actions -->
                                    <td class="text-center">
                                        <!-- Modification du compte -->
                                        <a class="fa-regular fa-pen-to-square"
                                           href="<?= $urlController ?>&action=edit&userId=<?= $compte["id"] ?>">
                                        </a>
                                        
                                        <!--
                                        Suppression du compte avec toutes les informations
                                        pour la pop-up de confirmation
                                        -->
                                        <a class="fa-regular fa-trash-can <?= $compte["id"] == $_SESSION["id"] ? "disable" : "" ?>"
                                        <?php if ($compte["id"] != $_SESSION["id"]) { /* on peut supprimer l'utilisateur */ ?>
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal"
                                            data-bs-action="<?= $urlController ?>&action=deleteUser&userId=<?= $compte["id"] ?>"
                                            data-bs-title="Êtes-vous sûr de vouloir supprimer <?= $prenom . " " . $nom ?> ?"
                                            data-bs-description="<?= "Vous êtes sur le point de supprimer "
                                                                        . $prenom . " " . $nom
                                                                        . " de la liste des utilisateurs. "
                                                                        . "Toutes les données associées à ce compte seront perdues." ?>"
                                        <?php } ?>>
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } catch(PDOException $pbRecuperationDonnees) { ?>
                            <tr>
                                <td colspan="6" class="texte-erreur">
                                    La connexion à la base de données a été interrompue.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>

                    <!-- Nombre de résultats -->
                     <tfoot>
                        <tr>
                            <td colspan="6">
                                <?= $comptes->rowCount() ?> utilisateur(s) trouvé(s)
                            </td>
                        </tr>
                     </tfoot>
                </table>
            </div>
        </div>

        <?php include "views/components/footer.php"; ?>
    </body>
</html>