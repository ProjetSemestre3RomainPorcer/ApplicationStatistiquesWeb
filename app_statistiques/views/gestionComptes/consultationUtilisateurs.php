<?php
    use yasmf\HttpHelper;

    $urlController = "index.php?controller=Comptes";

    /* Filtres de la recherche */
    $employeeName = HttpHelper::getParam('employeeName');
    $employeeSurname = HttpHelper::getParam('employeeSurname');
    $idComptes = []; // Stocke les id de tous les comptes
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Utilisateurs</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/consultations.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="outilsbootstrap-5.3.2-dist/js/bootstrap.js"></script>
        <script src="/app_statistiques/views/scripts/gestionModals.js" defer></script>
    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <!-- Pop-up pour suppression d'utilisateur -->

        <!-- Modal -->
        <div class="modal fade" id="del-user-popup" tabindex="-1" 
             aria-labelledby="page-delete-user" aria-hidden="true">
          <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
              <div class="modal-header">
                <h1 class="modal-title fs-5" id="modal-del-user-title">
                    Êtes-vous sûr de vouloir supprimer 
                    <span name="modal-complete-username"></span>
                </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" 
                        aria-label="Close"></button>
              </div>
              <div class="modal-body" id="modal-del-user-message">
                Vous êtes sur le point de supprimer 
                    <span name="modal-complete-username"></span>
                de la liste des utilisateurs. Toutes données associées à ce 
                compte seront perdus !
                <br>
                Êtes-vous sur de vouloir supprimer ce compte utilisateur ?
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" 
                        data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" 
                        id="btn-confirm-delete-user">Confirmer</button>
              </div>
            </div>
          </div>
        </div>

        <!-- toasters -->

        <!-- toaster pour suppression effectuée avec succès -->

        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="del-user-success-toast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex success-container">
                <div class="toast-body">
                    <div class="inner-toast-body">
                        <i class="fa-regular fa-circle-check success-mark"></i>
                        <span ><?= isset($successToastMessage) ? $successToastMessage : "" ?></span> 
                    </div>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

        <!-- suppression impossible pour cause de réservations -->


        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="del-user-error-toast" class="toast align-items-center border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex success-container">
                <div class="toast-body">
                    <div class="inner-toast-body">
                        <i class="fa-regular fa-circle-xmark cross-mark"></i>
                        <span><?= isset($errorToastMessage) ? $errorToastMessage : "" ?></span> 
                    </div>
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>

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
                        <label for="name-filter" class="me-3 me-sm-2">Nom :</label>
                        <input type="text" name="employeeName"
                               placeholder="ex: Doe" class="form-control"
                               value="<?= htmlspecialchars($employeeName) ?>">
                    </div>

                    <div>
                        <label for="surname-filter" class="me-2">Prénom :</label>
                        <input type="text" name="employeeSurname"
                               placeholder="ex: John" class="form-control"
                               value="<?= htmlspecialchars($employeeSurname) ?>">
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
                            <th style="width: 25%;">Nom</th>
                            <th style="width: 25%;">Prénom</th>
                            <th style="width: 20%;">N° de téléphone</th>
                            <th style="width: 10%;">Actions</th>
                        </tr>
                    </thead>

                    <!-- Données -->
                    <tbody class="table-group-divider">
                        <?php 
                        try {
                            while ($compte = $comptes->fetch()) {  // TODO ==> try catch
                                $idComptes[] = $compte["id"];
                        ?>
                            <tr>
                                <td><?= $compte["nom"] ?></td>
                                <td><?= $compte["prenom"] ?></td>
                                <td><?= $compte["telephone"] ?></td>

                                <!-- Actions -->
                                <td class="text-center">
                                    <!-- Modification du compte -->
                                    <a class="fa-regular fa-pen-to-square"
                                       href="<?= $urlController ?>&action=modifier&userId=<?= $compte["id"] ?>">
                                    </a>
                                    <!-- Suppression du compte -->
                                    <a class="fa-regular fa-trash-can"
                                       name="del-user" id="del-user-
                                       <?= htmlspecialchars("$compte[id]-$compte[nom]-$compte[prenom]") ?>">
                                    </a>
                                </td>
                            </tr>
                        <?php } 
                            } catch(PDOException $pbRecuperationDonnees) {
                            echo "". $pbRecuperationDonnees->getMessage(); // TODO: Rediriger vers page d'erreur (code 500)
                            } ?>
                    </tbody>

                    <!-- Nombre de résultats -->
                     <tfoot>
                        <tr>
                            <td colspan="4">
                                <?= $comptes->rowCount() ?> utilisateur(s) trouvé(s)
                                <?php  ?>
                            </td>
                        </tr>
                     </tfoot>
                </table>
            </div>
        </div>

        
        <?php 

        /* Affichage des toasts */
        
        if (isset($toastType)) {
            if ($toastType == "deleteUserSuccess") {
                echo "<script>bootstrap.Toast.getOrCreateInstance(document.getElementById('del-user-success-toast')).show()</script>";
            } else if ($toastType == "deleteUserError") {
                echo "<script>bootstrap.Toast.getOrCreateInstance(document.getElementById('del-user-error-toast')).show()</script>";
            }
        }
        ?>

        <!-- TODO footer -->
    </body>
</html>