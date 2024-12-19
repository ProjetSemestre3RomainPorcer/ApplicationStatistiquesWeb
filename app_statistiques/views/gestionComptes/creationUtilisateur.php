<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Création Utilisateur</title>

        <!-- Feuilles CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">
        <link rel="stylesheet" href="/app_statistiques/static/css/creationUtilisateur.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.1/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>

    <body>
        <!-- TODO faire l'affichage de la pop-up si création d'un administrateur -->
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
                <div class="col-12">
                    <h1 class="mb-3">Création d'un utilisateur</h1>
                    <!-- Affichage de la réussite ou de l'échec de la création d'un utilisateur -->
                    <?php
                        // if (isset($isUserCree)) {
                        //     echo '<div class="col-12">';
                        //     if ($isUserCree == true) {
                        //         echo '<p>'.$message.'</p>';
                        //     } else {
                        //         echo '<p class="text-danger">'.$message.'</p>';
                        //         $nom = $_POST['name'];
                        //         $prenom = $_POST['firstname'];
                        //         $tel = $_POST['phone'];
                        //         $login = $_POST['login'];
                        //         $role = $_POST['role'];
                        //     }
                        //     echo '</div>';
                        // }
                        
                    ?>
                    <!-- Zone de création de l'utilisateur -->
                    <form class="zoneCreation" method="post" action="index.php?controller=Comptes&action=creer">
                        <!-- Permet de vérifier s'il s'agit du 1er lancement de la page ou de l'envoi du formulaire -->
                        <input type="text" name="creation" value="creationLancee" hidden  />
                        <a class="btn btn-dark ms-3 mt-3" href="index.php?controller=Comptes">
                            <i class="fa-solid fa-arrow-left"></i>
                            Retour
                        </a>
                        <div class="row p-3">
                            <!-- Champs de saisie -->
                            <h2>Informations personnelles</h2>
                            <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-none">
                                <?php
                                    // if (isset($isUserCree) && array_key_exists("nom", $champsVides) 
                                    //                        || array_key_exists("nom", $champsLongs)
                                    //                        || array_key_exists("homonymes", $champsInvalides)) {
                                    //     echo "<label for='name' name='Nom' class='text-danger'>Nom</label><br>";
                                    // } else {
                                    //     echo '<label for="name" name="Nom">Nom</label><br>';
                                    // }
                                
                                ?>
                                <input class="form-control col-12" type='text' 
                                       name='name' 
                                       value='<?=htmlspecialchars($nom);?>' 
                                       placeholder='ex: Kam'
                                       maxlength="50" required/>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-none">
                                <?php    
                                    // if (isset($isUserCree) && array_key_exists("prenom", $champsVides) 
                                    //                        || array_key_exists("prenom", $champsLongs)
                                    //                        || array_key_exists("homonymes", $champsInvalides)) {
                                    //     echo '<label for="firstname" name="Prénom" class="text-danger">Prénom</label><br>';
                                    // } else {
                                    //     echo '<label for="firstname" name="Prénom">Prénom</label><br>';
                                    // }
                                ?>
                                <input class="form-control col-12" type="text" 
                                       name="firstname" 
                                       value="<?=htmlspecialchars($prenom);?>" 
                                       placeholder="ex: Casimir"
                                       maxlength="50" required/>
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 mb-5">
                                <?php
                                    // if (isset($isUserCree) && array_key_exists("telephone", $champsVides)) {
                                    //     echo '<label for="phone" name="Téléphone" class="text-danger">N° de Téléphone</label><br>';
                                    // } else {
                                    //     echo '<label for="phone" name="Téléphone">N° de Téléphone</label><br>';
                                    // }
                                ?>
                                <input class="form-control col-12" type="text" 
                                       name="phone" 
                                       value="<?=htmlspecialchars($tel);?>" 
                                       placeholder="ex: 1234 ou 0781890933"/>
                            </div>
                            <h2>Informations connexion</h2>
                            <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-none">
                                <?php
                                    // if (isset($isUserCree) && array_key_exists("identifiant", $champsVides) 
                                    //                        || array_key_exists("identifiant", $champsLongs)
                                    //                        || array_key_exists("idSimilaire", $champsInvalides)) {
                                    //     echo '<label for="login" name="Identifiant" class="text-danger">Identifiant</label><br>';
                                    // } else {
                                    //     echo '<label for="login" name="Identifiant">Identifiant</label><br>';
                                    // }
                                ?>
                                <input type="text" class="form-control col-12" 
                                       name="login" 
                                       value="<?=htmlspecialchars($login);?>" 
                                       placeholder="ex: kamc" />
                            </div>
                            <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-none mb-5">
                                <?php
                                    // if (isset($isUserCree) && array_key_exists("mdp", $champsVides)
                                    //                        || array_key_exists("mdp", $champsLongs)) {
                                    //     echo '<label for="password" name="Mot de passe" class="text-danger">Mot de passe</label><br>';
                                    // } else {
                                    //     echo '<label for="password" name="Mot de passe">Mot de passe</label><br>';
                                    // }
                                ?>
                                <input type="password" class="form-control col-12" 
                                       name="password" placeholder="Entrez le mot de passe"/>
                            </div>

                            <!-- Liste des rôles -->
                            <h2>Catégorie</h2>
                            <div class="col-12 col-md-6 col-lg-4 mb-3 mb-md-5 mb-lg-1">
                                <select name="role" id="role" class="form-select col-12">
                                    <?php
                                        while ($role = $roles->fetch()) {
                                            echo "<option value='".$role['id']."'>".$role['nomRole']."</option>";
                                        }
                                    ?> 
                                </select>
                            </div>

                                <!-- Bouton de validation/annulation -->
                            <div class="col-12 row d-flex flex-row-reverse">
                                <button type="submit" name ="create" class="btn btn-primary order-1 order-md-1 col-12 col-md-4 col-lg-3 text-right">Créer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </body>
</html>
