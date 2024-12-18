<?php
    use yasmf\HttpHelper;
    use controllers\AuthentificationController;

    /* Utilisation des variables de session */
    $prenomUtilisateur = $_SESSION["name"]; 
    $nomUtilisateur = $_SESSION["surname"]; 
    $isAdmin = AuthentificationController::isUserAdmin();

    $currentController = HttpHelper::getParam("controller") ?: "Home";
?>

<footer class="mt-5 container-fluid row">
    <!-- Partie gauche -->
    <p class="title-body-secondary col-12">© 2024 ApplicationStatistiquesWeb</p>

    <!-- Partie droite -->
    <div class="footer-links col-12">
        <div class="col mb-3">
            <div class="footer-title">Pages</div>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="index.php" class="nav-link p-0 text-body-secondary">
                        Accueil
                    </a>
                </li>
                <?php if ($isAdmin) { ?>
                    <li class="nav-item mb-2">
                        <a href="index.php?controller=Comptes"
                           class="nav-link p-0 text-body-secondary nav-link">
                            Comptes
                        </a>
                    </li>
                <?php } ?>
                <li class="nav-item mb-2">
                    <a href="index.php?controller=Salles" 
                       class="nav-link p-0 text-body-secondary">
                        Salles
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="index.php?controller=Reservations"
                       class="nav-link p-0 text-body-secondary">
                        Réservations
                    </a>
                </li>
            </ul>
        </div>

        <div class="col mb-3">
            <div class="footer-title">Liens utiles</div>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="#" class="nav-link p-0 text-body-secondary">
                        Documentation utilisateur
                    </a>
                </li>
                <?php if ($isAdmin) { ?>
                    <li class="nav-item mb-2">
                        <a href="#" class="nav-link p-0 text-body-secondary">
                            Documentation administrateur
                        </a>
                    </li>
                <?php } ?>
                <li class="nav-item mb-2">
                    <a href="index.php?controller=MentionsLegales"
                       class="nav-link p-0 text-body-secondary">
                        Mentions légales
                    </a>
                </li>
            </ul>
        </div>
    </div>
</footer>