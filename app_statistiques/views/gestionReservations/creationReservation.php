<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Création Réservation</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/creation.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

        <!-- Choice JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css">
        <script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>

        <!-- Scripts JS -->
        <script src="/app_statistiques/views/scripts/gestionCreationReservation.js" defer></script>
        <script src="/app_statistiques/views/scripts/listesDeroulantes/creationReservation.js" defer></script>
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
        
        <div class="container">
            <div class="row">
                <h1 class="mb-4">Création d'une réservation</h1>
                
                <!-- Zone de création de la réservation -->
                <form class="zoneFormulaire" method="POST"
                        action="index.php?controller=Reservations&action=creer">

                    <a class="btn btn-dark ms-3 mb-3" href="index.php?controller=Reservations">
                        <i class="fa-solid fa-arrow-left"></i>
                        Retour
                    </a>

                    <div class="row p-3"> <!-- Champs de saisie -->
                        <!-- Information -->
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="salle">Salle</label><br>
                            <select name="salle" id="salle" class="form-select col-12" required>
                                <?php while ($listeSalle = $salles->fetch()) {
                                    echo '<option value="' . $listeSalle['id'] . '"';

                                    if (isset($salle) && $listeSalle['id'] == $salle) {
                                        echo ' selected ';
                                    }
                                    echo ' >';
                                    echo $listeSalle['nom'];
                                    echo '</option>';
                                } ?> 
                            </select>
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="activite">Activité</label><br>
                            <select name="activite" id="activite" class="form-select col-12" required>
                                <?php while ($listeActivite = $activites->fetch()) {
                                    echo '<option value="' . $listeActivite['id'] . '"';

                                    if (isset($activite) && $listeActivite['id'] == $activite) {
                                        echo ' selected ';
                                    }
                                    echo ' >';
                                    echo $listeActivite['nomActivite'];
                                    echo '</option>';
                                } ?> 
                            </select>    
                        </div>
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="details">Détails</label><br>
                            <input class="form-control col-12" type='text'
                                    name="details" id="details"
                                    value='<?= isset($details) ? htmlspecialchars($details) : ""; ?>' 
                                    maxlength="255">
                            <!-- Message d'erreur -->
                            <p class="text-danger text-italic" id="detailsError">
                        </div>
                    </div>
                    <div class="row p-3"> <!-- Champs de saisie -->
                        <!-- Temps -->
                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="date">Date</label><br>
                            <input class="form-control col-12" type='date'
                                    name="date" id="date"
                                    value='<?= isset($date) ? htmlspecialchars($date) : ""; ?>' 
                                    required>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="heureDebut">Heure de début</label><br>
                            <input class="form-control col-12" type="time" 
                                    name="heureDebut" id="heureDebut"
                                    value="<?= isset($heureDebut) ? htmlspecialchars($heureDebut) : ""; ?>" 
                                    required>
                            <!-- Message d'erreur -->
                            <p class="text-danger text-italic" id="startHourError">
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-5">
                            <label for="heureFin">Heure de fin</label><br>
                            <input class="form-control col-12" type="time" 
                                    name="heureFin" id="heureFin"
                                    value="<?= isset($heureFin) ? htmlspecialchars($heureFin) : ""; ?>" >
                            <!-- Message d'erreur -->
                            <p class="text-danger text-italic" id="endHourError">
                        </div>
                    </div>
                    <div class="row ps-3">
                        <div class="col-2">
                            <label for="intervenantExterieur">Intervenant extérieur ?</label>
                        </div>
                        <div class="col-1">
                            <input class="form-control" type="checkbox" 
                                   name="intervenantExterieur" id="intervenantExterieur"
                            <?php 
                                if(isset($intervenantExterieur) && $intervenantExterieur == "on") {
                                    echo ' checked ';
                                }
                            ?>
                            >
                        </div>
                    </div>
                    <div class="row p-3" id="zoneIntervenant">
                        <!-- Informations personnelles -->
                        <div class="col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="name">Nom</label><br>
                            <input class="form-control col-12" type='text'
                                    name="lastname" id="lastname"
                                    value='<?= isset($nom) ? htmlspecialchars($nom) : ""; ?>' 
                                    placeholder='ex: Dupont'
                                    maxlength="50">

                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="lastnameError">
                                <?php if (isset($nom) && $nom == null) {
                                    echo 'Le nom ne doit pas être vide'; 
                                } else if (isset($nom) && strlen($nom) > 50) {
                                    echo 'Le nom ne doit pas dépasser 50 caractères';
                                }?>
                            </p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-2 mb-md-none">
                            <label for="firstname">Prénom</label><br>
                            <input class="form-control col-12" type="text" 
                                    name="firstname" id="firstname"
                                    value="<?= isset($prenom) ? htmlspecialchars($prenom) : ""; ?>" 
                                    placeholder="ex: Jean"
                                    maxlength="50">
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="firstnameError">
                            <?php if (isset($prenom) && $prenom == null) {
                                    echo 'Le prénom ne doit pas être vide'; 
                                } else if (isset($prenom) && strlen($prenom) > 50) {
                                    echo 'Le prénom ne doit pas dépasser 50 caractères';
                                }?>
                            </p>       
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-5">
                            <label for="phone">N° de Téléphone</label><br>
                            <input class="form-control col-12" type="text" 
                                    name="phone" id="phone"
                                    value="<?= isset($tel) ? htmlspecialchars($tel) : ""; ?>" 
                                    placeholder="ex: 0666666666"
                                    maxlength="10">
                                    
                            <!-- Message d'erreur de saisie -->
                            <p class="text-danger text-italic" id="phoneError">
                            <?php if (isset($tel) && !preg_match('/^[0-9]{10}$/', $tel)) {
                                    echo 'Le numéro de téléphone doit avoir 10 chiffres'; 
                            } ?>
                            </p>
                        </div>

                        <div class="col-12 col-md-6 col-lg-4 mb-5">
                            <label for="organisme">Organisme</label><br>
                            <input class="form-control col-12" type="text" 
                                    name="organisme" id="organisme"
                                    value="<?= isset($organisme) ? htmlspecialchars($organisme) : ""; ?>" 
                                    maxlength="255">
                        </div>
                    </div>
                    <div class="row p-3">
                        <!-- Bouton de validation/annulation -->
                        <div class="col-12 d-flex flex-row-reverse">
                            <button type="submit" name="create"
                                    class="btn btn-primary order-1 order-md-1 col-12 col-md-4 col-lg-3">
                                Créer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?php include "views/components/footer.php"; ?>
    </body>
</html>
