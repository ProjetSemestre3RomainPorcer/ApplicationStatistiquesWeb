<div align="center">
  <h1>
    📈 Application de Statistiques Web
    <br>
    SAE 3.01 Développement d'une application
  </h1>
</div>
<br>
<p>
  Ce projet est réalisé dans le cadre de la SAE du semestre 3 d'étudiants en BUT Informatique à l'IUT de Rodez.<br>
  Il consiste en un site internet permettant la réservation de salles partagées d'une entreprise par ses employés.
</p>
<br>

## A propos du projet
L'entreprise dispose de salles partagées qui peuvent être réservées par tous les employés pour différentes activités (réunion, formation, etc.).
Un site internet existe déjà pour gérer les réservations des salles mais présente de nombreux défauts, nous sommes donc chargés de sa refonte.

Le site permet d'abord à des administrateurs de créer et gérer des comptes utilisateurs et des salles.  
Ensuite, il permet à tous les employés de réserver des salles mais aussi de consulter l'ensemble des salles et réservations.  
Le site permet, pour finir, d'exporter toutes les données dans des fichiers csv, exploitables dans [l'outil d'analyse statistiques](https://github.com/SAE3-01-DeveloppementApplication/ApplicationStatistiquesJava).

## Équipe
### Membres de l'équipe
L'équipe de développement est composée de :
- BONAFIS Louis (louis.bonafis@iut-rodez.fr) : [@lbonafis](https://github.com/lbonafis)
- GRIFFOUL Kélian (kelian.griffoul@iut-rodez.fr) : [@kgriffoul](https://github.com/kgriffoul)
- MARESCAUX Antoine (antoine.marescaux@iut-rodez.fr) : [@antoinemcx](https://github.com/antoinemcx)
- PORCER Romain (romain.porcer@iut-rodez.fr) : [Romain1427](https://github.com/Romain1427)
- SOLIGNAC Corentin (corentin.solignac@iut-rodez.fr) : [@CorentinSol](https://github.com/CorentinSol)

### Répartition des rôles
Puisque dans une SAE, les rôles de Product Owner et de Scrum Master peuvent changer selon les itérations :
| Itération                       | Product Owner          | Scrum Master           |
| ------------------------------- | ---------------------- | ---------------------  |
| IT0 (du 29/11/24 au 05/12/24)   | SOLIGNAC Corentin      | PORCER Romain          |
| IT1 (du 06/12/24 au 19/12/24)   |                        |                        |
| IT2 (du 20/12/24 au 09/01/25)   |                        |                        |

## Ressources
Board agile : [https://github.com/orgs/SAE3-01-DeveloppementApplication/projects/4](https://github.com/orgs/SAE3-01-DeveloppementApplication/projects/4)

Google Drive : [https://drive.google.com/drive/folders/114vqGSX9k4wWz0R_BICiwwgSvKH_cuRZ](https://drive.google.com/drive/folders/114vqGSX9k4wWz0R_BICiwwgSvKH_cuRZ?usp=sharing)

## Utilisation du projet
### Configuration
Nous utilisons [phpdotenv](https://github.com/vlucas/phpdotenv) pour récupérer les variables d'environnement utiles à la base de données, contenues dans un **.env**.  

Créez donc un fichier **.env** à la racine du projet et ajoutez-y le contenu du fichier **.env.example**. Complétez ensuite les différentes variables.

### Lancer l'application
Si le conteneur docker n'existe pas encore, exécutez les commandes suivantes :
```bash
$ docker compose up -d 
$ docker compose exec app_statistiques composer update
```

Rendez-vous maintenant sur [http://localhost:8080/app_statistiques](http://localhost:8080/app_statistiques) pour tester l'application web.  
Vous pouvez également accéder à phpmyadmin en vous rendant sur [http://localhost:6060](http://localhost:6060).

### D'autres commandes utiles
- Pour accéder aux logs de l'application :
```bash
$ docker logs app_statistiques_app --follow
```
- Pour arrêter et détruire les conteneurs :
```bash
$ docker compose down -v
```
- Pour accéder au conteneur une fois lancé :
```bash
$ docker compose exec app_statistiques bash
```
- Pour chercher des erreurs avec [PHPStan](https://phpstan.org) :
```
$ docker compose exec app_statistiques bash
$ php ./app_statistiques/lib/vendor/bin/phpstan --xdebug analyse -c ./phpstan.neon
```