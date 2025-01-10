<?php
    use controllers\AuthentificationController;

    $isAdmin = AuthentificationController::isUserAdmin();
?>

<footer class="container-fluid row classic-footer">
    <!-- Partie gauche -->
    <div class="footer-left col-12 col-md-4">
        <!-- Logo -->
        <div class="footer-logo">            
            ApplicationStatistiquesWeb
        </div>

        <p>© 2024 ApplicationStatistiquesWeb</p>
    </div>

    <!-- Partie droite -->
    <div class="footer-links col-12 col-md-8">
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
                    <a class="nav-link p-0 text-body-secondary"
                       href="static/files/NoticeEmploye.pdf" target="_blank">
                        Documentation utilisateur
                    </a>
                </li>
                <?php if ($isAdmin) { ?>
                    <li class="nav-item mb-2">
                        <a href="static/files/NoticeAdministrateur.pdf"
                           class="nav-link p-0 text-body-secondary" target="_blank">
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