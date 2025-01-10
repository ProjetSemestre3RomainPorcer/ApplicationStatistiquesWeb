<?php
    use yasmf\HttpHelper;
    use controllers\AuthentificationController;

    /* Utilisation des variables de session */
    $prenomUtilisateur = $_SESSION["name"]; 
    $nomUtilisateur = $_SESSION["surname"]; 
    $isAdmin = AuthentificationController::isUserAdmin();

    $currentController = HttpHelper::getParam("controller") ?: "Home";
?>

<!-- Menu de navigation -->
<header class="mb-5 navbar navbar-expand-lg">
    <div class="container-fluid">
        <!-- Logo de l'application -->
        <a class="navbar-brand" href="index.php?controller=Home">
            <img src="/app_statistiques/static/images/logo.png"
                alt="Logo de l'application statistiques" draggable="false">
                
            ApplicationStatistiquesWeb
        </a>

        <!-- Burger menu pour la version mobile -->
        <div data-bs-toggle="collapse" class="navbar-toggler" 
             data-bs-target="#menu">
             
            <div class="hamburger">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
        </div>

        <!-- Menu pour rediriger vers les pages -->
        <div class="collapse navbar-collapse justify-content-end" id="menu">
            <ul class="nav navbar-nav gap-1 gap-sm-3 gap-md-4">
                <li class="nav-item">
                    <a class="nav-link <?= $currentController == "Home" ? "active" : "" ?>"
                       href="index.php?controller=Home">
                        Accueil
                    </a>
                </li>
                <?php if ($isAdmin) { ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentController == "Comptes" ? "active" : "" ?>"
                           href="index.php?controller=Comptes">
                            Comptes
                        </a>
                    </li>
                <?php } ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentController == "Salles" ? "active" : "" ?>"
                       href="index.php?controller=Salles">
                        Salles
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $currentController == "Reservations" ? "active" : "" ?>"
                       href="index.php?controller=Reservations">
                        Réservations
                    </a>
                </li>

                <!-- Documentations -->
                <?php if ($isAdmin) { /* accès aux deux documentations */ ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button"
                           data-bs-toggle="dropdown" aria-expanded="false">
                           Aide
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item"
                                   href="static/files/NoticeEmploye.pdf"
                                   target="_blank">
                                    Documentation utilisateur
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item"
                                   href="static/files/NoticeAdministrateur.pdf"
                                   target="_blank">
                                    Documentation administrateur
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php } else { /* employé non administrateur */ ?> 
                    <li class="nav-item">
                        <a class="nav-link" href="static/files/NoticeEmploye.pdf"
                           target="_blank">
                           Aide
                        </a>
                    </li>
                <?php } ?>

                <?php if (AuthentificationController::isUserLoggedIn()) { ?>
                    <!-- Logo de l'utilisateur et bouton de déconnexion -->
                    <li class="nav-item dropdown">
                        <div class="nav-user dropdown-toggle" role="button"
                             data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="nav-link user-logo">
                                <?php
                                    // Initiales de l'utilisateur
                                    echo htmlspecialchars(strtoupper(substr($prenomUtilisateur, 0, 1)));
                                    echo htmlspecialchars(strtoupper(substr($nomUtilisateur, 0, 1)));
                                ?>
                            </span>
                        </div>
                        
                        <!-- Actions de l'utilisateur -->
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li class="dropdown-text">
                                <i class="fa-solid fa-user me-2"></i>
                                <?= htmlspecialchars($prenomUtilisateur . " " . $nomUtilisateur) ?>
                            </li>
                            <li class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger"
                                   href="index.php?controller=Authentification&action=deconnexion">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i>
                                    Se déconnecter
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php } else { ?>
                    <li class="nav-item">
                        <a class="nav-link" href="index.php?controller=Authentification">
                            Se connecter
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </div>
    </div>
</header>