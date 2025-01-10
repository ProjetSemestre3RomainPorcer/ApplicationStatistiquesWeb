<?php
    use yasmf\HttpHelper;

    $urlController = "index.php?controller=Salles&action=edit";

    /**
     * Vérifie si le logiciel passé en paramètres est dans la liste
     * @param string $logiciel le nom du logiciel à vérifier
     * @param array $logicielsPossibles la liste des logiciels 
     * @return bool vrai si le nom du logiciel est dans la liste
     */
    function isExistingSoftware(string $logiciel, array $logicielsPossibles): bool {
        $isInArray = false;
        for ($index = 0; 
            !$isInArray && $index < count($logicielsPossibles); 
             $index++) { 
            
            $isInArray = $logiciel == $logicielsPossibles[$index]["nom"];
        }

        return $isInArray;
    }
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title>
            <?= $_ENV["nomApplication"] ?> - Salles - Modification
        </title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/modification.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Choice JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

        <!-- Script JS -->
        <script src="/app_statistiques/views/scripts/listesDeroulantes/modificationSalle.js" defer></script>
        <script src="/app_statistiques/views/scripts/modificationSalle.js" defer></script>
    </head>

    <body>
        <?php include 'views/components/header.php'; ?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>

        <div class="container">
            <div class="zoneFormulaire">
                <a class="btn btn-dark" href="index.php?controller=Salles">
                    <i class="fa-solid fa-arrow-left"></i>
                    Retour
                </a>

                <!-- Titre de la page -->
                <h1 class="col-12 mt-5 mb-3 mb-md-4">
                    Modification de la salle
                    "<?= htmlspecialchars($nomActuel) ?>"
                </h1>
                
                <form action="<?= $urlController ?>&roomId=<?= $roomId ?>"
                      method="POST" class="d-flex flex-column gap-2" 
                      id="form-modif-salles">

                    <input type="text" name="edition" value="oui" hidden>

                    <div> <!-- Nom -->
                        <label for="nom">Nom</label>
                        <input type="text" id="nom" name="nom" class="form-control"
                               value="<?= htmlspecialchars($nom) ?>" 
                               maxlength="150" required>
                    </div>

                    <div> <!-- Capacité -->
                        <label for="capacite">Capacité</label>
                        <input type="number" id="capacite" name="capacite"
                               class="form-control"
                               value="<?= htmlspecialchars($capacite) ?>"
                               required>
                    </div>

                    <div> <!-- Vidéo projecteur -->
                        <label for="videoProjecteur">Présence de vidéo projecteur</label>

                        <div class="d-flex justify-content-between text-align-center">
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
                                    id="videoProjecteur-unspecified"
                                    class="form-check-input"
                                    value="unspecified"
                                    <?= $videoProjecteur == "unspecified" ? "checked" : "" ?>>
                                <label for="videoProjecteur-unspecified">
                                    Non précisé
                                </label>
                            </div>
                        </div>
                    </div>

                    <div> <!-- Écran XXL -->
                        <label for="ecranXXL">Présence d'un écran XXL</label>

                        <div class="d-flex justify-content-between text-align-center">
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
                                    id="ecranXXL-unspecified"
                                    class="form-check-input"
                                    value="unspecified"
                                    <?= $ecranXXL == "unspecified" ? "checked" : "" ?>>
                                <label for="ecranXXL-unspecified">
                                    Non précisé
                                </label>
                            </div>
                        </div>
                    </div>

                    <div> <!-- Nombre d'ordinateurs -->
                        <label for="nbOrdinateurs">Nombre d'ordinateurs</label>
                        <input type="number" id="nbOrdinateurs" name="nbOrdinateurs"
                               class="form-control"
                               value="<?= htmlspecialchars($nbOrdinateurs) ?>">
                    </div>

                    <div> <!-- Type de matériel -->
                        <label for="typeMateriel">Type de matériel</label>

                        <!-- Champ de sélection du type de matériel -->
                        <select id="typeMateriel" name="typeMateriel">
                            <?php
                                /* Element par défaut */
                                echo "<option value='null'";
                                if ($typeMateriel == ""
                                    || $typeMateriel == "null") {
                                    echo " selected";
                                }
                                echo ">Aucun</option>";

                                foreach($typesMaterielPossibles as $type) {
                                    echo "<option value='" . htmlspecialchars($type) . "'";
                                    if ($type == $typeMateriel) {
                                        echo " selected";
                                    }
                                    echo ">" . htmlspecialchars($type) . "</option>";
                                }

                                /* Cas où le type de matériel vient d'être ajouté */
                                if ($typeMateriel != "" // type bien sélectionné
                                    && !in_array($typeMateriel, $typesMaterielPossibles)) {

                                    echo "<option value='" . htmlspecialchars($typeMateriel) . "'";
                                    echo " selected";
                                    echo ">" . htmlspecialchars($typeMateriel) . "</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <div> <!-- Logiciels -->
                        <label for="logicielsInstalles">Logiciels installés</label>
                        <!-- Champ de sélection du type de matériel -->
                        <select id="logicielsInstalles"
                                name="logicielsInstalles[]" multiple>

                            <?php
                                /* Cas où un ou plusieurs logiciels viennent d'être ajoutés */
                                foreach($logicielsInstalles as $logiciel) {
                                    if (!isExistingSoftware($logiciel, $logicielsPossibles)) {
                                        $logicielsPossibles[]["nom"] = $logiciel;
                                    }
                                }

                                foreach($logicielsPossibles as $logiciel) {
                                    echo "<option value='" . htmlspecialchars($logiciel["nom"]) . "'";
                                    if ($logicielsInstalles !== null
                                        && in_array($logiciel["nom"], $logicielsInstalles)) {

                                        echo " selected";
                                    }
                                    echo ">" . htmlspecialchars($logiciel["nom"]) . "</option>";
                                }
                            ?>
                        </select>
                    </div>

                    <div> <!-- Imprimante -->
                        <label for="imprimante">Présence d'une imprimante</label>

                        <div class="d-flex justify-content-between text-align-center">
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
                                    id="imprimante-unspecified"
                                    class="form-check-input"
                                    value="unspecified"
                                    <?= $imprimante == "unspecified" ? "checked" : "" ?>>
                                <label for="imprimante-unspecified">
                                    Non précisé
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Pop-up de confirmation pour la modification d'une salle réservée -->
                    <div class="modal fade" id="modal" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <!-- En-tête de la pop-up -->
                                <div class="modal-header">
                                    <!-- titre -->
                                    <h1 class="modal-title fs-5">Êtes-vous sûr de modifier la salle ?</h1>

                                    <button type="button" class="btn-close"
                                            data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>

                                <!-- Corps (description) de la pop-up -->
                                <div class="modal-body">
                                    Vous êtes sur le point de modifier la salle  
                                    <?= htmlspecialchars($nom); ?>
                                    qui fait l'objet d'une ou plusieurs réservations.
                                </div>
                                
                                <!-- Boutons d'action -->
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" 
                                            data-bs-dismiss="modal">Annuler</button>
                                    <button type="submit" class="btn btn-primary" 
                                            id="btn-confirm">Confirmer</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Bouton de validation -->
                    <?php
                        /*
                         * Balise a pour ouvrir la pop-up ou
                         * button pour valider le formularie
                         */
                        echo "<" . ($isRoomBooked ? "a" : "button type='submit'");
                        echo " class='btn btn-primary mt-4' id='btn-enregistrement-modifications'";
                        if ($isRoomBooked) {
                            echo ' data-bs-toggle="modal"';
                            echo ' data-bs-target="#modal"';
                        }
                        echo ">Enregistrer les modifications</"; 
                        echo ($isRoomBooked ? "a" : "button") . ">";
                    ?>
                </form>
            </div>
        </div>

        <?php include 'views/components/footer.php'; ?>
    </body>
</html>