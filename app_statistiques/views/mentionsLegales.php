<?php
    require $_SERVER[ 'DOCUMENT_ROOT' ] . PREFIX_TO_RELATIVE_PATH . '/lib/vendor/autoload.php';

    use yasmf\HttpHelper;
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Mentions Légales</title>

        <!-- Feuille CSS -->
        <link rel="stylesheet" href="/app_statistiques/static/css/style.css">

        <!-- Frameworks -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    </head>

    <body>
        <?php include 'components/header.php'; ?>

        <div class="container">
            <h1>Mentions légales</h1>

            <h2>1. Editeurs du site</h2>
            <p>
                <!-- Propriétaire -->
                Ce site est la propriétée de
                <a href="iut-rodez.fr">
                    l'Institut Universitaire de Technologie de Rodez (IUT de Rodez)
                </a> :
                <ul class="no-list-type">
                    <li>50, avenue de Bordeaux</li>
                    <li>12000 Rodez - France</li>
                    <li>Tél : 05 65 77 10 80</li>
                    <li>Fax : 05 65 77 10 81</li>
                </ul>
            </p>

            <p>
                <!-- Editeurs -->
                Ce site a été développé dans son entiereté par 5 étudiants de l'IUT de Rodez :
                <ul>
                    <li><a href="mailto:louis.bonafis@iut-rodez.fr">BONAFIS Louis</a></li>
                    <li><a href="mailto:kelian.griffoul@iut-rodez.fr">GRIFFOUL Kélian</a></li>
                    <li><a href="mailto:antoine.marescaux@iut-rodez.fr">MARESCAUX Antoine</a></li>
                    <li><a href="mailto:romain.porcer@iut-rodez.fr">PORCER Romain</a></li>
                    <li><a href="mailto:corentin.solignac@iut-rodez.fr">SOLIGNAC Corentin</a></li>
                </ul>
            </p>

            <h2>2. Hébergement</h2>
            <p>
                Ce site est hébergé par CONTABO GMBH
                (localisation du siège social : GmbH Aschauer Strasse 32a 81549 Munich).
            </p>

            <h1 class="mt-4 mt-sm-5">Politique de confidentialité</h1>
            <p>
                Cette partie a pour objectif d'informer les visiteurs du site de notre politique
                concernant la collecte et l'utilisation des informations, incluant les données personnelles,
                si un utilisateur décide d'utiliser ce site en s'y connectant.

                <br><br>
                Si vous choisissez d'utiliser notre service, vous acceptez que nous collections
                et utilisions vos informations de la manière décrite dans la présente politique.
                <br>  
                Si vous n'acceptez pas, merci de ne pas utiliser notre site.

                <br><br>
                Les données personnelles que nous collections ont uniquement pour but
                de rendre notre site meilleur.
                Nous ne partagerons pas vos données personnelles avec qui que ce soit.
                <br>
                Notez bien que cette politique de confidentialité peut être changé à tout instant.
                Nous vous recommendons donc d'en prendre connaissance régulièrement.
            </p>

            <h2>1. Collecte et utilisation des informations</h2>
            <p>
                Lorsque vous vous connectez au site, nous collectons et utilisons uniquement
                votre identifiant et votre mot de passe de manière à vous permettre l'accès au site.
            </p>

            <h2>2. Cookies</h2>
            <p>
                Nous utilisons des cookies uniquement pour vous permettre de sauvegarder
                vos informations de connexion et de conserver votre session.
                <br>
                Les cookies sont stockés localement sur le disque dur de votre machine.
            </p>

            <h2>3. Liens vers d'autres sites web</h2>
            <p>
                Notre site peut contenir des liens vers d'autres sites web.
                Si vous cliquez sur un lien tiers, vous serez redirigé vers celui-ci.

                <br><br>
                Ces autres sites ne sont pas gérés par nous. Nous n'avons aucun contrôle
                sur ceux-ci et n'assumons aucune responsabilité dans le contenu et les pratiques de ceux-ci.
                <br>
                Nous vous encourageons donc à prendre connaissance de la politique de confidentialité de ces sites.
            </p>

            <h2>4. Nous contacter</h2>
            <p>
                Si vous constatez un bug lors de l'utilisation du site, ou que vous avez la
                moindre question concernant notre politique de confidentialité,
                merci de contacter les éditeurs à l'une des adresses mail suivantes :
                <ul>
                    <li>
                        BONAFIS Louis :
                        <a href="mailto:louis.bonafis@iut-rodez.fr">louis.bonafis@iut-rodez.fr</a>
                    </li>
                    <li>
                        GRIFFOUL Kélian :
                        <a href="mailto:kelian.griffoul@iut-rodez.fr">kelian.griffoul@iut-rodez.fr</a>
                    </li>
                    <li>
                        MARESCAUX Antoine :
                        <a href="mailto:antoine.marescaux@iut-rodez.fr">antoine.marescaux@iut-rodez.fr</a>
                    </li>
                    <li>
                        PORCER Romain :
                        <a href="mailto:romain.porcer@iut-rodez.fr">romain.porcer@iut-rodez.fr</a>
                    </li>
                    <li>
                        SOLIGNAC Corentin :
                        <a href="mailto:corentin.solignac@iut-rodez.fr">corentin.solignac@iut-rodez.fr</a>
                    </li>
                </ul>
            </p>

            <p>
                Vous pouvez aussi envoyer votre question au propriétaire (IUT de Rodez) par courrier
                à l'adresse ci-dessous indiquée ou par mail à rgpd@iut-rodez.fr.
                <ul class="no-list-type">
                    <li>Institut Universitaire de Technologie de Rodez (IUT de Rodez)</li>
                    <li>Service communication</li>
                    <li>50, avenue de Bordeaux</li>
                    <li>12000 Rodez - France</li>
                </ul>
            </p>
        </div>
    </body>
</html>