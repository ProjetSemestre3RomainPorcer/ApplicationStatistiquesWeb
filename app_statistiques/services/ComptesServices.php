<?php 
namespace services;

use PDO;

session_start();
class ComptesServices {


    public function authentification(PDO $pdo, string $login, string $password): bool {
        $sql = "SELECT login, password FROM Utilisateur WHERE login = :login";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam("login", $login);
        $stmt->execute();

        $row = $stmt->fetch();

        return $row && sha1($password) == $row["password"];
    }
}
?>