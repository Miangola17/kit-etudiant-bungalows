<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Vérification de disponibilité d'un bungalow.
 */
final class Disponibilite
{
    /**
     * Vérifie si un bungalow est libre pour une période donnée.
     *
     * @param PDO $db Connexion à la base
     * @param int $idBungalow Identifiant du bungalow
     * @param string $arrivee Date d'arrivée (AAAA-MM-JJ)
     * @param string $depart Date de départ (AAAA-MM-JJ)
     * @param int|null $idAIgnorer Identifiant d'une réservation à ignorer (pour modification)
     * @return bool true si le bungalow est libre, false sinon
     */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $idAIgnorer = null): bool
    {
        // Compte les réservations confirmées qui chevauchent la période demandée
        // Condition de chevauchement : (arrivee_existante < depart_demande) AND (depart_existante > arrivee_demande)
        $sql = 'SELECT COUNT(*) FROM reservation 
                 WHERE id_bungalow = :id_bungalow 
                 AND statut = :statut 
                 AND arrivee < :depart 
                 AND depart > :arrivee';
        
        $params = [
            ':id_bungalow' => $idBungalow,
            ':statut' => 'CONFIRMEE',
            ':depart' => $depart,
            ':arrivee' => $arrivee,
        ];

        // Si on doit ignorer une réservation spécifique (pour modification)
        if ($idAIgnorer !== null) {
            $sql .= ' AND id != :id_ignorer';
            $params[':id_ignorer'] = $idAIgnorer;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $nbReservations = (int) $stmt->fetchColumn();

        // Compte les périodes de fermeture qui chevauchent la période demandée
        $sqlFermeture = 'SELECT COUNT(*) FROM fermeture 
                         WHERE id_bungalow = :id_bungalow 
                         AND debut < :depart 
                         AND fin > :arrivee';
        
        $stmtFermeture = $db->prepare($sqlFermeture);
        $stmtFermeture->execute([
            ':id_bungalow' => $idBungalow,
            ':depart' => $depart,
            ':arrivee' => $arrivee,
        ]);
        $nbFermetures = (int) $stmtFermeture->fetchColumn();

        // Le bungalow est libre s'il n'y a ni réservation ni fermeture qui chevauchent
        return $nbReservations === 0 && $nbFermetures === 0;
    }
}
