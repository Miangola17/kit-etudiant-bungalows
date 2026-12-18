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
     * @throws \Exception Si la reservation est refusee
     */
    public static function reserver(PDO $db, array $demande, string $jour): int
    {
        // Demarrer une transaction avec verrou immediat
        $db->beginTransaction();

        try {
            // Recuperer le bungalow
            $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
            $stmt->execute([':id' => $demande['id_bungalow']]);
            $bungalow = $stmt->fetch();

            if ($bungalow === false) {
                throw new \Exception('Bungalow inexistant');
            }

            // Verifier la disponibilite
            if (!Disponibilite::estLibre($db, $demande['id_bungalow'], $demande['arrivee'], $demande['depart'])) {
                throw new \Exception('Bungalow occupe sur cette periode');
            }

            // Calculer le devis
            $devis = Devis::calculer($db, $bungalow, $demande, $jour);

            // Inserer la reservation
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

            // Valider la transaction
            $db->commit();

            return $idReservation;

        } catch (\Exception $e) {
            // Annuler la transaction en cas d'erreur
            $db->rollBack();
            throw $e;
        }
    }
}
