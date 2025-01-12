<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="icon" href="static/images/favicon.ico">
        <title><?= $_ENV["nomApplication"] ?> - Création Salle</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/creationSalle.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Choice JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

        <!-- Scripts JS -->
        <script src="/app_statistiques/views/scripts/gestionErreurCreationSalle.js" defer></script>
        <script src="/app_statistiques/views/scripts/listesDeroulantes/creationSalle.js" defer></script>
    </head>

    <body>
        <!-- Affichage de la barre de navigation -->
        <?php include "views/components/header.php";?>

        <!-- Toaster pour message de succès ou d'erreur -->
        <?php
            if (isset($toastType) && isset($toastMessage)) {
                include 'views/components/toaster.php';
            }
        ?>
        
        <div class="container mb-3">
            <div class="row">
                <!-- Espacement pour page de taille moyenne et supérieure -->
                <div class="col-lg-2"></div>

                <div class="col-12 col-lg-8">
                    <h1 class="mb-3">Création d'une salle</h1>
                    <!-- Zone de création d'une salle -->
                    <form class="zoneCreation" method="post" action="index.php?controller=Salles&action=creer">
                        <!-- Permet de vérifier s'il s'agit du 1er lancement de la page ou de l'envoi du formulaire -->
                        <input type="text" name="creation" value="creationLancee" hidden  />
                        <a class="btn btn-dark ms-3 mt-3" href="index.php?controller=Salles">
                            <i class="fa-solid fa-arrow-left"></i>
                            Retour
                        </a>
                        <div class="row p-3">
                            <!-- Champs de saisie -->
                            <h2>Informations de la salle</h2>
                            <div class="col-12 col-lg-6 mb-3 mb-md-none">
                                <label for="name">Nom</label><br>
                                <input class="form-control col-12" type='text'
                                       name="roomName" id="roomName"
                                       value='<?=htmlspecialchars($roomName);?>' 
                                       placeholder='ex: A9'
                                       maxlength="50" required>
                                <p class="text-danger text-italic" id="roomNameError">
                                    <?php if (isset($roomName) && $roomName == null) {
                                        echo 'Le nom de la salle est obligatoire'; 
                                    } else if (strlen($roomName) <= 0) {
                                        echo 'Le nom ne doit pas être vide'; 
                                    }else if (isset($roomName) && strlen($roomName) > 50) {
                                        echo 'Le nom ne doit pas dépasser 50 caractères';
                                    }?>
                                </p>
                            </div>
                            <div class="col-12 col-lg-6 mb-3 mb-md-none">
                                <label for="roomCapacity">Capacité</label><br>
                                <input class="form-control col-12" type="number" 
                                       name="roomCapacity" id="roomCapacity"
                                       value="<?= htmlspecialchars($roomCapacity); ?>" 
                                       placeholder="ex: 22" required>
                                <p class="text-danger text-italic" id="roomCapacityError">
                                <?php if (isset($roomCapacity) && $roomCapacity == null) {
                                        echo 'La capacité doit être référencé'; 
                                    } else if (!is_numeric($roomCapacity)) {
                                        echo 'La capacité d\'une salle est un nombre !'; 
                                    }?>
                                </p>       
                            </div>
                            <div class="col-12 mb-4 tech-room-container gap-2">
                                <label for="isTechRoom">C'est une salle informatique</label>
                                <input type="checkbox" name="isTechRoom" id="isTechRoom"
                                 <?=isset($isTechRoom) && $isTechRoom == 'on' ? " checked" : "";?>>
                            </div>
                            <div class="col-12 col-lg-6 mb-3 mb-md-none">
                                <label for="nbComputer">Nombre d'ordinateurs</label><br>
                                <input class="form-control col-12" type="number" 
                                    name="nbComputer" id="nbComputer"
                                    value="<?=htmlspecialchars($nbComputer);?>" 
                                    placeholder="ex: 22"/>
                                <p class="text-danger text-italic" id="nbComputerError"></p>       
                            </div>   

                            <label for="hasProjector" class="mt-4 mb-2">Présence d'un vidéo projecteur ?</label><br>
                            <div class="radiobutton-container">
                                <div class="radio-label">
                                    <label for="hasProjYes">Oui</label>
                                    <input type="radio" name="hasProjector" id="hasProjYes"
                                           value="yes" <?= $hasProjector == 'yes' ? " checked" : ""?>>
                                </div>
                                <div class="radio-label">
                                    <label for="hasProjNo">Non</label>
                                    <input type="radio" name="hasProjector" id="hasProjNo"
                                           value="no" <?= $hasProjector == 'no' ? " checked" : ""?>>
                                </div>
                                <div class="radio-label">
                                    <label for="hasProjUnd">Non précisé</label>
                                    <input type="radio" name="hasProjector" id="hasProjUnd"
                                           value="undefined" <?= $hasProjector == "" || $hasProjector == 'undefined' ? " checked" : ""?>>
                                </div>
                            </div>    

                            <label for="hasXXLScreen" class="mt-4 mb-2">Présence d'un écran XXL ?</label><br>
                            <div class="radiobutton-container">
                                <div class="radio-label">
                                    <label for="hasXXLScreenYes">Oui</label>
                                    <input type="radio" name="hasXXLScreen" id="hasXXLScreenYes"
                                           value="yes" <?= $hasXXLScreen == 'yes' ? " checked" : ""?>>
                                </div>
                                <div class="radio-label">
                                    <label for="hasXXLScreenNo">Non</label>
                                    <input type="radio" name="hasXXLScreen" id="hasXXLScreenNo"
                                           value="no" <?= $hasXXLScreen == 'no' ? " checked" : ""?>>
                                </div>
                                <div class="radio-label">
                                    <label for="hasXXLScreenUnd">Non précisé</label>
                                    <input type="radio" name="hasXXLScreen" id="hasXXLScreenUnd"
                                           value="undefined" <?= $hasXXLScreen == "" || $hasXXLScreen == 'undefined' ? " checked" : ""?>>
                                </div>
                            </div>    

                            <label for="hasPrinter" class="mt-4 mb-2">Présence d'une imprimante ?</label><br>
                            <div class="radiobutton-yn">
                                <div class="radio-label">
                                    <label for="hasPrinterYes">Oui</label>
                                    <input type="radio" name="hasPrinter" id="hasPrinterYes"
                                           value="yes" <?= $hasPrinter == 'yes' ? " checked" : ""?>>
                                </div>
                                <div class="radio-label">
                                    <label for="hasPrinterNo">Non</label>
                                    <input type="radio" name="hasPrinter" id="hasPrinterNo"
                                           value="no" <?= $hasPrinter == "" || $hasPrinter == 'no' ? " checked" : ""?>>
                                </div>
                            </div>   
                            
                            <div class="col-lg-7">
                                <label for="typeMateriel" class="mt-3 mb-2">Type de matériel</label>
                                <!-- Champ de sélection du type de matériel -->
                                <select id="typeMateriel" name="typeMateriel">
                                    <?php 
                                    $ordre = 0;
                                    foreach($typesMaterielPossibles as $id => $type) {
                                        echo "<option value='" . $type . "'";
                                        if ($type == $typeMaterielSelectionne
                                            || ($typeMaterielSelectionne == ""
                                                && $ordre == 0)) {
                                            echo " selected";
                                        }
                                        $ordre += 1;
                                        echo ">" . htmlspecialchars($type) . "</option>";
                                    } ?>
                                </select>
                            </div>

                            <div class="col-lg-7"> <!-- Logiciels -->
                                <label for="logicielsInstalles" class="mt-3 mb-2">
                                    Logiciels installés
                                </label>

                                <!-- Champ de sélection du type de matériel -->
                                <select id="logicielsInstalles"
                                        name="logicielsInstalles[]"  multiple>

                                    <?php 
                                    if ($logicielsSelectionnes != null) {
                                        foreach($logicielsPossibles as $logiciel) {
                                            echo "<option value='" . $logiciel["nom"] . "'";
                                            if (in_array($logiciel["nom"], $logicielsSelectionnes)) {
                                                echo " selected";
                                            }
                                            echo ">" . htmlspecialchars($logiciel["nom"]) . "</option>";
                                        } 
                                    } else {
                                        foreach($logicielsPossibles as $logiciel) {
                                            echo "<option value='" . $logiciel["nom"] . "'";
                                            echo ">" . htmlspecialchars($logiciel["nom"]) . "</option>";
                                        } 
                                    } 

                                    ?>
                                </select>
                            </div>

                            <!-- Bouton de validation/annulation -->
                            <div class="col-12 row d-flex flex-row-reverse mt-5">
                                <button type="submit" name ="create"
                                        class="btn btn-primary order-1 order-md-1 col-12 col-lg-5 col-lg-4 text-right">
                                    Créer
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include "views/components/footer.php"; ?>
    </body>
</html>
