
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="../../S3/Uniform_test_2024_2025_V3/www/outils/bootstrap-5.3.2-dist/css/bootstrap.min.css">
        <link rel="stylesheet" href="../../S3/Uniform_test_2024_2025_V3/www/outils/fontawesome-free-6.5.1-web/css/all.css">
        <link rel="stylesheet" href="style.css">

        <title>Consultation des utilisateurs</title>
    </head>
    <body>
        <div class="container-fluid">

            <!-- Header à mettre ici -->
            <div class="header-placeholder">
                placeholder du header | Supprimer ce code une fois le header codé
            </div>
            <!-- Header à mettre ici -->
            <br>
            <div class="main">
                <div class="col-12 main-title">
                    <h2>Consultation des utilisateurs</h2>
                </div>
                <br>
                <form class="row" action="pageConsultationUtilisateurs.php" method="post">

                    <div class="col-md-3">
                        <label for="name-filter">Nom : &nbsp;&nbsp;</label>
                        <input type="text" name="employe-name" id="name-filter">
                    </div>

                    <!--Evite de coller les éléments quand la page
                        est utilisé sur mobile / tablette
                        -->
                    <br class="col d-md-none d-sm-block d-block">
                    <br class="col d-md-none d-sm-block d-block">
                    <div class="col-md-3">
                        <label for="surname-filter">Prénom : &nbsp;&nbsp;</label>
                        <input type="text" name="employe-surname" id="surname-filter">
                    </div>
    
                        <!--Evite de coller les éléments quand la page
                            est utilisé sur mobile / tablette
                            -->
                    <br class="col d-md-none d-sm-block d-block">
                    <br class="col d-md-none d-sm-block d-block">

                    <div class="col-6 filter-btn">
                        <button class="secondary-btn-style">Appliquer</button>
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <!--Evite de coller les éléments quand la page
                            est utilisé sur mobile / tablette
                            -->
                        <br class="col d-md-none d-sm-block d-block">
                        <br class="col d-md-none d-sm-block d-block">

                        <button class="primary-btn-style">Supprimer</button>
                        <br>
                        <br>
                        <br>

                    </div>

                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col" style="width: 25%;">Nom</th>
                                <th scope="col" style="width: 25%;">Prénom</th>
                                <th scope="col" style="width: 20%;">N° de téléphone</th>
                                <th scope="col" style="width: 15%;"></th>
                            </tr>
                        </thead>
                        <tbody class="table-group-divider">
                            <tr>
                                <td scope="row">Doe</td>
                                <td scope="row">John</td>
                                <td scope="row">0606060606</td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>
                            </tr>
                            <tr>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>                        </tr>
                            <tr>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>                        </tr>
                            <tr>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>
                            </tr>
                            <tr>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>
                            </tr>
                            <tr>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row"></td>
                                <td scope="row">
                                    <button class="fa-regular fa-pen-to-square pen"></button>
                                    <button class="fa-regular fa-trash-can trash-can"></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </form>

            </div>
            <br>
            <br>
            <footer class="row">
                <div class="col-3">Lorem ipsum dolor sit amet consectetur adipisicing elit. Obcaecati, sed? Numquam saepe optio commodi iste consequatur eveniet voluptas velit consectetur veritatis aliquam laboriosam omnis, odio eum reprehenderit amet ipsum dolores!</div>
                <div class="col-3">Lorem ipsum, dolor sit amet consectetur adipisicing elit. Vel vero soluta suscipit, voluptatum, sed voluptates voluptate ipsum, eos ipsa inventore neque nulla cumque adipisci sequi dicta totam sint impedit. Dicta.</div>
                <div class="col-3">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptates, voluptatum eligendi vel explicabo odio id voluptatem hic et nesciunt delectus veritatis itaque! Aliquid, nam aspernatur hic officiis illo culpa tempora.</div>
            </footer>
        </div>
    </body>
</html>