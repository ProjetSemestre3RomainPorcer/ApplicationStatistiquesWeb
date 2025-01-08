<?php
namespace services;

use PDO;
use PDOStatement;

/**
 * Contient les traitements liés aux réservations des salles.
 * 
 * @author Groupe S3
 */
class ReservationsService {

    /**
     * Récupère les réservations à venir d'un employé
     *
     * @param PDO $pdo l'objet pdo
     * @param string $idUtilisateur id de l'employé
     * @return PDOStatement les réservations à venir de l'employé
     */
    public function getReservationsFutures(PDO $pdo, string $idUtilisateur
                                          ): PDOStatement {
        $sql = "SELECT *
                FROM informations_reservations
                WHERE idEmploye = (SELECT idPersonne
                                   FROM Utilisateur
                                   WHERE Utilisateur.id = :idUtilisateur)
                AND date > CURDATE();";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam("idUtilisateur", $idUtilisateur);
        $stmt->execute();

        return $stmt;
    }

    /**
     * Récupère les activités
     *
     * @param PDO $pdo l'objet pdo
     * @return PDOStatement les activités
     */
    public function getActivites(PDO $pdo): ?PDOStatement {
        $sql = "SELECT *
                FROM Activite";

        try {
            $stmt = $pdo->query($sql);
            return $stmt;
        } catch (PDOException $e) {
            return null;
        }
    }

        /** 
     * Crée une personne.
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $nom le nom de la personne
     * @param string $prenom le prénom de la personne
     * @param string $tel le numéro de téléphone de la personne
     * @param int $estExterne 0 si la personne est interne, 1 si
     *            la personne est externe
     * @return bool true si la réservation est créée, false sinon
     */
    public static function creerReservation(PDO $pdo, string $salle,
                                              string $employe, string $activite,
                                              string $date, string $heureDebut,
                                              string $heureFin, string $details,
                                              bool $intervenant,
                                              ?string $nom, ?string $prenom,
                                              ?string $tel, ?string $organisme
                                              ): bool {

                                
        $pdo->beginTransaction();
        $idPersonne = null;
        if ($intervenant) {
            $idPersonne = -1;

            /* Récupération de l'identifiant de la "Personne" */
            $idPersonne = ComptesService::creerPersonne($pdo, $nom, $prenom, 
                                                        $tel, 1);
            if ($idPersonne == -1 || $idPersonne === null) { // erreur
                $pdo->rollBack();
                return false;
            } else {
                echo '<script>console.log("'.$idPersonne.'")</script>';
            }
        }

        try { // tentative d'insertion de la réservation
            $sql = "INSERT INTO Reservation(date, heureDebut, heureFin, detail, 
                                            organisme, idActivite, idSalle, 
                                            idEmploye, idIntervenant) 
                    VALUES (STR_TO_DATE(:date, '%Y-%m-%d'),
                            STR_TO_DATE(:heureDebut, '%H:%i'),
                            STR_TO_DATE(:heureFin, '%H:%i'),
                            :details,:organisme,:idActivite,:idSalle,:idEmploye,
                            :idIntervenant)";

            $stmt = $pdo->prepare($sql);
            $stmt->execute([ 'date'       => $date,
                             'heureDebut' => $heureDebut,
                             'heureFin'       => $heureFin,
                             'details' => $details,
                             'organisme' => $organisme,
                             'idActivite' => $activite,
                             'idSalle' => $salle,
                             'idEmploye' => $employe,
                             'idIntervenant' => $idPersonne
                            ]);
            $pdo->commit();
        } catch (PDOException $e){ // erreur lors de l'insertion
            $pdo->rollBack();
            return false;
        }
        return true;
    }

    /**
     * Vérifie que la salle ne soit pas déja réservé sur une période
     * donnée
     * 
     * @param PDO $pdo l'objet pdo
     * @param string $salle la salle réservée
     * @param string $date la date de la réservation
     * @param string $heureDebut l'heure de début de la réservation
     * @param string $heureFin, l'heure de fin de la réservation
     *            la personne est externe
     * @return bool true si la salle est déjà réservée, false sinon
     */
    public static function dejaReserve(PDO $pdo, string $salle, string $date,
                                       string $heureDebut, string $heureFin
                                       ): bool {

        $sql = "SELECT idSalle, date, heureDebut, heurefin
                FROM Reservation
                WHERE idSalle = :salle
                AND date = STR_TO_DATE(:date, '%Y-%m-%d')
                AND STR_TO_DATE(:heureDebut, '%H:%i') < heureFin
                AND STR_TO_DATE(:heureFin, '%H:%i') > heureDebut";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['salle' => $salle,
                        'date'  => $date,
                        'heureDebut' => $heureDebut,
                        'heureFin' => $heureFin     ]);
        
        if($stmt->fetch()) {
            return true; // Salle déjà réservée
        }
        return false;
    }
}