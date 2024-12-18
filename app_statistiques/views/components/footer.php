<?php
    use yasmf\HttpHelper;
    use controllers\AuthentificationController;

    /* Utilisation des variables de session */
    $prenomUtilisateur = $_SESSION["name"]; 
    $nomUtilisateur = $_SESSION["surname"]; 
    $isAdmin = AuthentificationController::isUserAdmin();

    $currentController = HttpHelper::getParam("controller") ?: "Home";
?>
<br><br><br>
<footer class="mt-5 navbar-fixed-bottom row">
    <p class="title-body-secondary col-12">© 2024 ApplicationStatistiquesWeb</p>

    <div class="footer-links col-12">
        <div class="col mb-3">
        <h5>Pages</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="index.php" class="nav-link p-0 text-body-secondary nav-link">Accueil</a></li>
            <?php if ($isAdmin) { ?>
                <li class="nav-item mb-2"><a href="index.php?controller=Comptes" class="nav-link p-0 text-body-secondary nav-link">Comptes</a></li>
            <?php } ?>
            <li class="nav-item mb-2"><a href="index.php?controller=Salles" class="nav-link p-0 text-body-secondary">Salles</a></li>
            <li class="nav-item mb-2"><a href="index.php?controller=Reservations" class="nav-link p-0 text-body-secondary">Réservations</a></li>
        </ul>
        </div>

        <div class="col mb-3">
        <h5>Liens utiles</h5>
        <ul class="nav flex-column">
            <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Aide utilisateur</a></li>
            <?php if ($isAdmin) { ?>
                <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Aide Administrateur</a></li>
            <?php } ?>
            <li class="nav-item mb-2"><a href="#" class="nav-link p-0 text-body-secondary">Mentions légales</a></li>
        </ul>
        </div>
    </div>

  </footer>