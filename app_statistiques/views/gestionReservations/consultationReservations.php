<?php
    use yasmf\HttpHelper;

    $urlController = "index.php?controller=Reservations";
?>

<!DOCTYPE html>
<html lang="fr" style="height:initial;">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Réservations</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/consultations.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Choice JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>  

        <script src="/app_statistiques/views/scripts/listesDeroulantes/consultationReservations.js" defer></script>
        <!-- Scripts JS pour la gestion des pop-up -->
        <script src="/app_statistiques/views/scripts/gestionModals.js" defer></script>
        <script src="/app_statistiques/views/scripts/consultationReservations.js" defer></script>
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
            <h1 class="col-12">Consultation des réservations</h1>

            <!-- Bouton d'accès à l'ajout de comptes -->
            <div class="col-12 mt-4 mt-sm-5">
                <a href="index.php?controller=Reservations&action=creer"
                   class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i>
                    Créer une réservation
                </a>
            </div>

            <div class="row mt-4">
                <!-- Formulaire des filtres -->
                <form class="d-flex flex-column flex-lg-row flex-md-wrap flex-lg-nowrap gap-4 gap-xl-5"
                      action="<?= $urlController ?>" method="POST">

                    <div class="row">
                        <div class="show-own-reservations-filter mt-2 mb-3">
                            <label for="own-reservation">Je ne veux que mes réservations</label>
                            <input type="checkbox" name="own-reservation" id="own-reservation-btn-id"
                                   class="form-check-input ms-1"
                            <?= isset($_POST["own-reservation"]) ? " checked" : ""?>>
                        </div>

                        <div class="mb-2 col-lg-4 col-md-6 col-12">
                            <label for="name-filter" class="me-2">Employé :</label>
                            <input type="text" name="employeeName" id="name-filter"
                                   placeholder="ex: John Doe" class="form-control"
                                   value="<?= isset($_POST["employeeName"]) ? $_POST["employeeName"] : ""?>">
                            <p id="name-filter-error" class="error-message"></p>

                        </div>

                        <div class="mb-2 col-lg-4 col-md-6 col-12">
                            <div id="activity-filter-container">
                                <label class="me-2" for="choices-activity-filter">Activité :</label>
                                <select name="activityName" id="activity-filter">
                                    <option value=''>Sélectionnez une activité</option>
                                    <?php 
                                    while ($activite = $listeActivites->fetch()) {
                                        echo '<option value='.$activite["nomActivite"];
                                        if (isset($_POST["activityName"]) && $_POST["activityName"] == $activite["nomActivite"]) {
                                            echo ' selected ';
                                        }
                                        echo '>'.htmlspecialchars($activite["nomActivite"]).'</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <p></p> <!--Zone vide pour espacer les zones de manière homogène-->
                        </div>
                        
                        <div class="mb-2 col-lg-4 col-md-6 col-sm-12">
                            <label for="room-filter" class="me-2">Salle :</label>
                            <input type="text" name="roomName" id="room-filter"
                                   placeholder="ex: A7" class="form-control"
                                   value="<?= isset($_POST["roomName"]) ? $_POST["roomName"] : ""?>">
                            <p id="room-filter-error" class="error-message"></p>
                        </div>
                        
                        <div class="date-hour-container flex-column flex-lg-row justify-content-lg-between justify-content-xl-start">
                            <div class="date-container gap-4 me-xl-5 pe-xl-3">
                                <div>
                                    <label for="min-date-filter" class="me-2">Entre le :</label>
                                    <input type="date" name="dateMin" id="min-date-filter"
                                        class="form-control"
                                        value="<?= isset($_POST["dateMin"]) ? htmlspecialchars($_POST["dateMin"]) : "" ?>">
                                    <p id="min-date-filter-error" class="error-message"></p>
                                </div>
                                
                                <div>
                                    <label for="max-date-filter" class="me-2"> Et le :</label>
                                    <input type="date" name="dateMax" id="max-date-filter"
                                        class="form-control"
                                        value="<?= isset($_POST["dateMax"]) ? htmlspecialchars($_POST["dateMax"]) : "" ?>">
                                </div>
                            </div>
                            <div class="hour-container gap-4 ms-xl-5">
                                <div>
                                    <label for="min-hour-filter" class="me-2">Depuis </label>
                                    <input type="time" name="hourMin" id="min-hour-filter"
                                        class="form-control"
                                        value="<?= isset($_POST["hourMin"]) ? htmlspecialchars($_POST["hourMin"]) : "" ?>">
                                    <p id="min-hour-filter-error" class="error-message"></p>

                                </div>
                            
                                <div>
                                    <label for="max-hour-filter" class="me-2"> Jusqu'à </label>
                                    <input type="time" name="hourMax" id="max-hour-filter"
                                        class="form-control"
                                        value="<?= isset($_POST["hourMax"]) ? htmlspecialchars($_POST["hourMax"]) : "" ?>">
                                </div>
                            </div>
                        </div>
                        

                        <!-- Bouton d'actions sur les filtres -->
                        <div class="d-flex flex-row gap-3 align-content-center ml-0 ml-md-2 mt-3 mb-5">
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
                    </div>
                </form>
            </div>

            <!-- Tableau des réservations de l'utilisateur à venir  -->
            <table class="table table-bordered mt-4">
                <!-- En-tête du tableau -->
                <thead>
                    <tr>
                        <th>Salle</th>
                        <th>Employé</th>
                        <th>Activité</th>
                        <th>Date</th>
                        <th>Heure de début</th>
                        <th>Heure de fin</th>
                        <th>Détail</th>
                        <th>Intervenant</th>
                        <th>Organisme</th>
                        <th class="action-column">Actions</th>
                    </tr>
                </thead>

                <!-- Données du tableau -->
                <?php
                    if (!isset($recherche)) {
                        /* Base de données inaccessible */
                        echo "<tbody><tr>";
                        echo "    <td colspan='10'>Impossible de récupérer les réservations.</td>";
                        echo "</tr></tbody>";
                    } else if ($recherche->rowCount() == 0) {
                        /* Aucune réservation */
                        echo "<tbody><tr>";
                        echo "    <td colspan='10'>Aucune réservation à venir.</td>";
                        echo "</tr></tbody>";
                    } else {
                        /* Affichage des réservations futures */
                        echo "<tbody>";
                        while ($ligne = $recherche->fetch()) {
                            echo "<tr>";
                            echo "    <td>" . htmlspecialchars($ligne["salle"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["employe"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["activite"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["date"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["heureDebut"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["heureFin"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["detail"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["intervenant"]) . "</td>";
                            echo "    <td>" . htmlspecialchars($ligne["organisme"]) . "</td>";
                            ?>
                            <!-- Actions -->
                            <td class="text-center">
                                <!-- Modification du compte -->
                                <a class="<?= "fa-regular fa-pen-to-square"
                                              . ($ligne["idUser"] == $_SESSION["id"]
                                                 ? "" : " disable") ?>"
                                    <?php if ($ligne["idUser"] == $_SESSION["id"]) {
                                        /* Réservation de l'utilisateur */
                                        echo 'href="' . $urlController;
                                        echo '&action=edit&reservationId=' . htmlspecialchars($ligne["resaId"]) . '"';
                                    } ?>>
                                </a>
                                
                                <!--
                                Suppression de la réservation avec toutes les informations
                                pour la pop-up de confirmation
                                -->
                                <a class="<?= "fa-regular fa-trash-can"
                                              . ($ligne["idUser"] == $_SESSION["id"]
                                                 ? "" : " disable") ?>"
                                    <?php if ($ligne["idUser"] == $_SESSION["id"]) {
                                        /* Réservation de l'utilisateur */ ?>
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal"
                                        data-bs-action="<?= $urlController ?>&action=deleteResa&resaId=<?= htmlspecialchars($ligne["resaId"]) ?>"
                                        data-bs-title="Êtes-vous sûr de vouloir supprimer cette réservation ?"
                                        data-bs-description="<?=
                                            "Vous êtes sur le point de supprimer la réservation de la salle '"
                                            . htmlspecialchars($ligne["salle"]) . "' effectuée pour le " 
                                            . htmlspecialchars($ligne["date"]) . " entre "
                                            . htmlspecialchars($ligne["heureDebut"]) . " et " 
                                            . htmlspecialchars($ligne["heureFin"])
                                            . " de la liste des réservations. "
                                            . "Cette action est irréversible."; ?>"
                                    <?php } ?>>
                                </a>
                            </td>
                            <?php
                            echo "</tr>";
                        }
                        echo "</tbody>";

                        /* Nombre de résultats dans le footer */
                        echo "<tfoot><tr>";
                        echo "    <td colspan='10'>" . $recherche->rowCount();
                        echo " réservation(s) trouvée(s)</td>";
                        echo "</tr></tfoot>";
                    }
                ?>
            </table>
        </div>

        <?php include "views/components/footer.php"; ?>
    </body>
</html>