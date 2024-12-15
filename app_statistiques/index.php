<?php
const PREFIX_TO_RELATIVE_PATH = "/app_statistiques";
require $_SERVER[ 'DOCUMENT_ROOT' ] . PREFIX_TO_RELATIVE_PATH . '/lib/vendor/autoload.php';

use application\DefaultComponentFactory;
use yasmf\DataSource;
use yasmf\Router;


/* Chargement du fichier .env */
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
$dotenv->required(["MYSQL_USER", "MYSQL_DATABASE", "MYSQL_PASSWORD"]);

// Nom affiché sur les pages
$_ENV["nomApplication"] = "ApplicationStatistiquesWeb";

/* Connexion à la base de données */
$data_source = new DataSource(
    "app_statistiques_db", // conteneur host
    3306, // port dans le conteneur
    $_ENV["MYSQL_DATABASE"], 
    $_ENV["MYSQL_USER"],
    $_ENV["MYSQL_PASSWORD"],
    "utf8mb4"
);

/* Routage */
$router = new Router(new DefaultComponentFactory());
try {
    $router->route(PREFIX_TO_RELATIVE_PATH, $data_source);
} catch (PDOException $e) {
    $router->route(PREFIX_TO_RELATIVE_PATH); // base de données innaccessible
}