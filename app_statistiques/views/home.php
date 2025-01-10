<?php
    require $_SERVER[ 'DOCUMENT_ROOT' ] . PREFIX_TO_RELATIVE_PATH . '/lib/vendor/autoload.php';
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Accueil</title>

        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
    </head>

    <body>
        <?php include 'components/header.php'; ?>

        <!-- Toaster pour message de succès ou d'erreur de l'exportation -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>

        <div class="container">
            <!-- Message de bienvenue -->
            <h1>
                Bonjour
                <span class="fst-italic">
                    <?= $_SESSION["name"] ?> <?= $_SESSION["surname"] ?></span>,
            </h1>

            <div class="row mt-3 mt-md-5 pt-md-5">
                <!-- Bouton d'accès rapide à l'ajout de réservations -->
                <div class="col-5 col-lg-3">
                    <a href="index.php?controller=Reservations&action=creer" class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Nouvelle réservation
                    </a>
                </div>
                <!-- Bouton d'export -->
                <div class="col-5 col-lg-3">
                    <a href="index.php?controller=Download"
                       class="btn btn-secondary">
                        Exporter les données
                    </a>
                </div>
            </div>

            <!-- Tableau des réservations de l'utilisateur à venir  -->
            <div class="mt-4">
                <h2>Vos réservations à venir</h2>
                <table class="table table-bordered">
                    <!-- En-tête du tableau -->
                    <thead>
                        <tr>
                            <th>Identifiant</th>
                            <th>Salle</th>
                            <th>Employé</th>
                            <th>Activité</th>
                            <th>Date</th>
                            <th>Heure de début</th>
                            <th>Heure de fin</th>
                            <th>Détail</th>
                            <th>Intervenant</th>
                            <th>Organisme</th>
                        </tr>
                    </thead>

                    <!-- Données du tableau -->
                    <?php
                        if (!isset($recherche) || $recherche->rowCount() == 0) {
                            /* Aucune réservation */
                            echo "<tbody><tr>";
                            echo "    <td colspan='10'>Aucune réservation à venir.</td>";
                            echo "</tr></tbody>";
                        } else {
                            /* Affichage des réservations futures */
                            echo "<tbody>";
                            while ($ligne = $recherche->fetch()) {
                                echo "<tr>";
                                echo "    <td>" . $ligne["id"] . "</td>";
                                echo "    <td>" . $ligne["nom"] . "</td>";
                                echo "    <td>" . $ligne["identiteEmploye"] . "</td>";
                                echo "    <td>" . $ligne["nomActivite"] . "</td>";
                                echo "    <td>" . $ligne["date"] . "</td>";
                                echo "    <td>" . $ligne["heureDebut"] . "</td>";
                                echo "    <td>" . $ligne["heureFin"] . "</td>";
                                echo "    <td>" . $ligne["detail"] . "</td>";
                                echo "    <td>" . $ligne["identiteIntervenant"] . "</td>";
                                echo "    <td>" . $ligne["organisme"] . "</td>";
                                echo "</tr>";
                            }
                            echo "</tbody>";

                            /* Nombre de résultats dans le footer */
                            echo "<tfoot><tr>";
                            echo "    <td colspan='10'>" . $recherche->rowCount();
                            echo " réservation(s) trouvé(s)</td>";
                            echo "</tr></tfoot>";
                        }
                    ?>
                </table>
            </div>
        </div>
        <?php include "components/footer.php"; ?>
    </body>
</html>