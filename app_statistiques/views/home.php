<?php
    require $_SERVER[ 'DOCUMENT_ROOT' ] . PREFIX_TO_RELATIVE_PATH . '/lib/vendor/autoload.php';

    use yasmf\HttpHelper;
?>

<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <title><?= $_ENV["nomApplication"] ?> - Accueil</title>
    </head>

    <body>
        <h1>Hello World</h1>
    </body>
</html>