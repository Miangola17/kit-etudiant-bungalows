<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Enregistrement d'une reservation avec transaction securisee.
 */
final class Reservation
{
    /**
     * Enregistre une reservation dans la base.
     * Refait tous les controles et le calcul du devis, puis enregistre avec une transaction.
     *
     * @param PDO $db Connexion a la base
     * @param array $demande Donnees de la demande
     * @param string $jour Date du jour
     * @return int Identifiant de la reservation creee
     * @throws ReservationRefusee Si la reservation est refusee
     */
    public static function reserver(PDO $db, array $demande, string $jour): int
    {
        try {
            $db->exec('BEGIN IMMEDIATE');
        } catch (\PDOException $e) {
            $codeSqlite = (int) ($e->errorInfo[1] ?? 0);
            if ($codeSqlite === 5 || $codeSqlite === 6) {
                throw new ReservationRefusee(
                    ['Une autre reservation est en cours. Reessayez.'],
                    $e
                );
            }
            throw $e;
        }
        $transactionOuverte = true;

        try {
            $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $stmt->execute([':id' => $demande['id_bungalow']]);
            $bungalow = $stmt->fetch();

            $erreurs = Validation::refus(
                $db,
                $bungalow === false ? null : $bungalow,
                $demande,
                $jour
            );
            if ($erreurs !== []) {
                throw new ReservationRefusee($erreurs);
            }

            $devis = Devis::calculer($db, $bungalow, $demande, $jour);

            $sql = 'INSERT INTO reservation 
                    (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants, 
                     statut, net, taxe, verse, cree_le) 
                    VALUES 
                    (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
                     :statut, :net, :taxe, :verse, :cree_le)';

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':id_bungalow' => $demande['id_bungalow'],
                ':nom_client' => $demande['nom_client'],
                ':email' => $demande['email'],
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => $demande['adultes'],
                ':enfants' => $demande['enfants'],
                ':statut' => 'CONFIRMEE',
                ':net' => $devis['net'],
                ':taxe' => $devis['taxe'],
                ':verse' => $devis['acompte'],
                ':cree_le' => $jour,
            ]);

            $idReservation = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            $transactionOuverte = false;

            return $idReservation;
        } catch (\Throwable $e) {
            if ($transactionOuverte) {
                $db->exec('ROLLBACK');
            }
            throw $e;
        }
    }
}
