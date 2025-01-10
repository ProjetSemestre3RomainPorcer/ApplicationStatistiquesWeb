<?php
    $urlController = "index.php?controller=Salles";

    /*
     * Vérification des filtres avancés pour ouvrir la zone si
     * un des filtres a été saisi
     */
    $hasFiltreAvanceSelectionne
    = (isset($videoProjecteur) && $videoProjecteur != "ind")
      || (isset($ecranXXL) && $ecranXXL != "ind")
      || ($nbOrdinateurs && intval($nbOrdinateurs) > 0)
      || (isset($typeMateriel) && $typeMateriel != "")
      || (isset($imprimante) && $imprimante != "ind")
      || (isset($logicielsInstalles) && count($logicielsInstalles) > 0);
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Salles</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/consultations.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Scripts JS pour la gestion des pop-up -->
        <script src="/app_statistiques/views/scripts/gestionModals.js" defer></script>

        <!-- Scripts -->
        <script src="/app_statistiques/views/scripts/gestionChoixMultiples.js" defer></script>

    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <?php if (isset($isAdmin) && $isAdmin) {
            /* Pop-up pour confirmer la suppression d'une salle */
            include 'views/components/modal.php';
        } /* else l'utilisateur ne peut pas supprimer de salles */ ?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>

        <div class="container">
            <!-- Titre de la page -->
            <h1 class="col-12">Consultation des salles</h1>

            <!-- Bouton d'accès à l'ajout de comptes -->
            <?php if (isset($isAdmin) && $isAdmin) { ?>
                <div class="col-12 mt-4 mt-sm-5">
                    <a href="<?= $urlController ?>&action=create"
                    class="btn btn-primary">
                        <i class="fa-solid fa-plus"></i>
                        Créer une salle
                    </a>
                </div>
            <?php } ?>

            <form class="row mt-5" action="<?= $urlController ?>" method="POST">
                <!-- Formulaire des filtres -->
                <div class="d-flex flex-column flex-md-row gap-4 gap-md-5">
                    <!-- Filtres constants -->
                    <div>
                        <label for="identifiant-filter" class="me-3 me-sm-2">
                            Identifiant :
                        </label>
                        <input type="text" name="identifiant" id="identifiant-filter"
                               placeholder="ex: A6" class="form-control"
                               value="<?= isset($identifiant)
                                          ? htmlspecialchars($identifiant) : "" ?>">
                    </div>

                    <div>
                        <label for="capacite-filter" class="me-3 me-sm-2">
                            Capacité minimale :
                        </label>
                        <input type="number" name="capacite" id="capacite-filter"
                            placeholder="ex: 2" class="form-control" min="0"
                            value="<?= $capacite
                                       ? htmlspecialchars($capacite) : "0" ?>">
                    </div>
                </div>

                <!-- Bouton d'actions sur les filtres -->
                <div class="mt-4 d-flex flex-column flex-sm-row gap-4 ml-0 ml-md-2">
                    <!-- Bouton pour afficher les filtres avancés -->
                    <div class="btn btn-border-primary btnFiltresAvances me-4<?= $hasFiltreAvanceSelectionne ? "" : " collapsed" ?>"
                         data-bs-toggle="collapse"
                         data-bs-target=".advanced-filters-collapse"
                         aria-expanded="<?= $hasFiltreAvanceSelectionne ?>">
                        Filtres avancés
                    </div>

                    <div class="d-flex gap-4">
                        <button type="submit" class="btn btn-primary" id="submit-btn">
                            Appliquer
                        </button>
                        <a class="btn btn-secondary"
                           href="<?= $urlController ?>&action=viderFiltres">
                            Supprimer les filtres
                        </a>
                    </div>
                </div>
                
                <div class="mt-3 collapse advanced-filters-collapse <?= $hasFiltreAvanceSelectionne ? "show" : "" ?>">
                    <div class="advanced-filters d-flex flex-column gap-3">
                        <!-- Vidéo projecteur -->
                        <div class="d-flex gap-2 gap-sm-4 flex-column flex-sm-row">
                            <span class="me-3 me-sm-2">
                                Vidéo projecteur :
                            </span>

                            <div class="d-flex gap-3 gap-sm-4 text-align-center">
                                <div>
                                    <input type="radio" name="videoProjecteur"
                                        id="videoProjecteur-yes"
                                        class="form-check-input"
                                        value="yes"
                                        <?= $videoProjecteur == "yes" ? "checked" : "" ?>>
                                    <label for="videoProjecteur-yes">Oui</label>
                                </div>

                                <div>
                                    <input type="radio" name="videoProjecteur"
                                        id="videoProjecteur-no"
                                        class="form-check-input"
                                        value="no"
                                        <?= $videoProjecteur == "no" ? "checked" : "" ?>>
                                    <label for="videoProjecteur-no">Non</label>
                                </div>

                                <div>
                                    <input type="radio" name="videoProjecteur"
                                        id="videoProjecteur-indifferent"
                                        class="form-check-input"
                                        value="ind"
                                        <?= $videoProjecteur == "ind" ? "checked" : "" ?>>
                                    <label for="videoProjecteur-indifferent">
                                        Indifférent
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Ecran XXL -->
                        <div class="d-flex gap-2 gap-sm-4 flex-column flex-sm-row">
                            <span class="me-3 me-sm-2">
                                Écran XXL :
                            </span>

                            <div class="d-flex gap-3 gap-sm-4 text-align-center">
                                <div>
                                    <input type="radio" name="ecranXXL"
                                        id="ecranXXL-yes"
                                        class="form-check-input"
                                        value="yes"
                                        <?= $ecranXXL == "yes" ? "checked" : "" ?>>
                                    <label for="ecranXXL-yes">Oui</label>
                                </div>

                                <div>
                                    <input type="radio" name="ecranXXL"
                                        id="ecranXXL-no"
                                        class="form-check-input"
                                        value="no"
                                        <?= $ecranXXL == "no" ? "checked" : "" ?>>
                                    <label for="ecranXXL-no">Non</label>
                                </div>

                                <div>
                                    <input type="radio" name="ecranXXL"
                                        id="ecranXXL-indifferent"
                                        class="form-check-input"
                                        value="ind"
                                        <?= $ecranXXL == "ind" ? "checked" : "" ?>>
                                    <label for="ecranXXL-indifferent">
                                        Indifférent
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Nombre d'ordinateurs -->
                        <div>
                            <label for="nbOrdinateurs-filter" class="me-3 me-sm-2">
                                Nombre d'ordinateurs :
                            </label>
                            <input type="number" name="nbOrdinateurs"
                                   id="nbOrdinateurs-filter" min="0"
                                   placeholder="ex: 2" class="form-control"
                                   value="<?= $nbOrdinateurs
                                              ? htmlspecialchars($nbOrdinateurs)
                                              : "0" ?>">
                        </div>

                        <!-- Type de matériel -->
                        <div>
                            <label for="typeMateriel-filter" class="me-3 me-sm-2">
                                Type de matériel :
                            </label>
                            <input type="text" name="typeMateriel"
                                   id="typeMateriel-filter"
                                   placeholder="ex: PC Windows" class="form-control"
                                   value="<?= isset($typeMateriel)
                                               ? htmlspecialchars($typeMateriel) : "" ?>">
                        </div>

                        <!-- Logiciels installés -->
                        <div class="d-flex align-items-center">
                            <label for="logicielsInstalles-filter" class="me-3 me-sm-2">
                                Logiciels installés :
                            </label>
                            
                            <div class="dropdown show">
                                <!-- Bouton pour afficher la liste de logiciels -->

                                <!-- Champ de sélection avec un placeholder -->
                                <select id="logicielsInstalles-filter" name="logicielsInstalles[]" multiple>
                                <?php foreach($logiciels as $logiciel) {
                                            echo "<option value='" . $logiciel["id"] . "'";
                                            if (in_array($logiciel["id"], $logicielsInstalles)) {
                                                echo " selected";
                                            }
                                            echo ">" . $logiciel["nom"] . "</option>";
                                        } ?>
                                </select>
                                <!-- Liste de logiciels -->
                            </div>
                        </div>
                        
                        <!-- Imprimante -->
                        <div class="d-flex gap-2 gap-sm-4 flex-column flex-sm-row">
                            <span class="me-3 me-sm-2">
                                Imprimante :
                            </span>

                            <div class="d-flex gap-3 gap-sm-4 text-align-center">
                                <div>
                                    <input type="radio" name="imprimante"
                                        id="imprimante-yes"
                                        class="form-check-input"
                                        value="yes"
                                        <?= $imprimante == "yes" ? "checked" : "" ?>>
                                    <label for="imprimante-yes">Oui</label>
                                </div>

                                <div>
                                    <input type="radio" name="imprimante"
                                        id="imprimante-no"
                                        class="form-check-input"
                                        value="no"
                                        <?= $imprimante == "no" ? "checked" : "" ?>>
                                    <label for="imprimante-no">Non</label>
                                </div>

                                <div>
                                    <input type="radio" name="imprimante"
                                        id="imprimante-indifferent"
                                        class="form-check-input"
                                        value="ind"
                                        <?= $imprimante == "ind" ? "checked" : "" ?>>
                                    <label for="imprimante-indifferent">
                                        Indifférent
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <div class="row mt-5">
                <table class="table table-bordered mt-2 mt-md-3">
                    <!-- En-tête du tableau -->
                    <thead>
                        <tr>
                            <th>Identifiant</th>
                            <th>Capacité</th>
                            <th>Vidéo projecteur</th>
                            <th>Écran XXL</th>
                            <th>Nombre d'ordinateurs</th>
                            <th>Type de matériel</th>
                            <th>Logiciels</th>
                            <th>Imprimante</th>
                            <?php if (isset($isAdmin) && $isAdmin) { ?>
                                <th>Actions</th>
                            <?php } /* else l'utilisateur ne peut pas modifier ou supprimer */ ?>
                        </tr>
                    </thead>

                    <!-- Données -->
                    <tbody class="table-group-divider">
                        <?php try {
                            while ($salle = $salles->fetch()) {
                                $identifiant = htmlspecialchars($salle["nom"]);

                                // Affichage des booléens
                                $videoProjecteur = "";
                                if ($salle["videoProjecteur"] === 1) {
                                    $videoProjecteur = "Oui";
                                } else if ($salle["videoProjecteur"] === 0) {
                                    $videoProjecteur = "Non";
                                }
                                $ecranXXL = "";
                                if ($salle["ecranXXL"] === 1) {
                                    $ecranXXL = "Oui";
                                } else if ($salle["ecranXXL"] === 0) {
                                    $ecranXXL = "Non";
                                }
                                $imprimante = "";
                                if ($salle["imprimante"] === 1) {
                                    $imprimante = "Oui";
                                } else if ($salle["imprimante"] === 0) {
                                    $imprimante = "Non";
                                }
                                ?>

                                <tr>
                                    <td><?= $identifiant ?></td>
                                    <td><?= htmlspecialchars($salle["capacite"]) ?></td>
                                    <td><?= $videoProjecteur ?></td>
                                    <td><?= $ecranXXL ?></td>
                                    <td><?= $salle["nbOrdinateurs"] ?: "" ?></td>
                                    <td><?= $salle["typeMateriel"]
                                            ? htmlspecialchars($salle["typeMateriel"])
                                            : ""
                                        ?>
                                    </td>
                                    <td><?= $salle["logiciels"]
                                            ? htmlspecialchars($salle["logiciels"])
                                            : ""
                                        ?>
                                    </td>
                                    <td><?= $imprimante ?></td>

                                    <!-- Actions -->
                                    <?php if (isset($isAdmin) && $isAdmin) { ?>
                                        <td class="text-center">
                                            <!-- Modification de la salle -->
                                            <a class="fa-regular fa-pen-to-square"
                                            href="<?= $urlController ?>&action=edit&roomId=<?= $salle["id"] ?>">
                                            </a>
                                            
                                            <!--
                                            Suppression de la salle avec toutes les
                                            informations pour la pop-up de confirmation
                                            -->
                                            <a class="fa-regular fa-trash-can"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modal"
                                            data-bs-action="<?= $urlController ?>&action=delete&roomId=<?= $salle["id"] ?>"
                                            data-bs-title="Êtes-vous sûr de vouloir supprimer la salle '<?= $identifiant ?>' ?"
                                            data-bs-description="<?= "Vous êtes sur le point de supprimer la salle '"
                                                                        . $identifiant . "'. Cette action est irreversible." ?>">
                                            </a>
                                        </td>
                                    <?php } /* else l'utilisateur ne peut pas modifier ou supprimer */ ?>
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
                            <td colspan="9">
                                <?= $salles->rowCount() ?> salle(s) trouvée(s)
                            </td>
                        </tr>
                     </tfoot>
                </table>
            </div>
        </div>

        <?php include "views/components/footer.php"; ?>
    </body>
</html>