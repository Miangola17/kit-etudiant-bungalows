<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Vérification de disponibilite d'un bungalow.
 */
final class Disponibilite
{
    /**
     * Verifie si un bungalow est libre pour une periode donnee.
     *
     * @params PDO $db Connexion a la base
     * @param int $idBungalow Identifiant du bungalow
     * @param string $arrivee Date d'arrivee (AAAA-MM-JJ)
     * @param string $depart Date de depart (AAAA-MM-JJ)
     * @param int|null $idAIgnorer Identifiant d'une reservation a ignorer (pour modification)
     * @return bool true si le bungalow est libre, false sinon
     */
    public static function estLibre(PDO $db, int $idBungalow, string $arrivee, string $depart, ?int $idAIgnorer = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM reservation 
                 WHERE id_bungalow = :id_bungalow 
                 AND statut = :statut 
                 AND arrivee < :depart 
                 AND depart >= :arrivee';
        
        $params = [
            ':id_bungalow' => $idBungalow,
            ':statut' => 'CONFIRMEE',
            ':depart' => $depart,
            ':arrivee' => $arrivee,
        ];

        // Si on doit ignorer une reservation specifique (pour modification)
        if ($idAIgnorer !== null) {
            $sql .= ' AND id != :id_ignorer';
            $params[':id_ignorer'] = $idAIgnorer;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $nbReservations = (int) $stmt->fetchColumn();

        // Compte les periodes de fermeture qui chevauchent la periode demandee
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

        // Le bungalow est libre s'il n'y a ni reservation ni fermeture qui chevauchent
        return $nbReservations === 0 && $nbFermetures === 0;
    }
}
