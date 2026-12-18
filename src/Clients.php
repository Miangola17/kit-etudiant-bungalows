<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Gestion des clients et de leur historique de séjours.
 */
final class Clients
{
    /**
     * Compte le nombre de séjours terminés d'un client.
     * Un séjour terminé est une réservation CONFIRMEE dont le départ est à la date du jour ou avant.
     * L'email est comparé en ignorant les majuscules et les espaces autour.
     *
     * @param PDO $db Connexion à la base
     * @param string $email Email du client
     * @param string $jour Date du jour (pour déterminer si un séjour est terminé)
     * @return int Nombre de séjours terminés
     */
    public static function sejoursTermines(PDO $db, string $email, string $jour): int
    {
        // Normaliser l'email : trim + minuscules
        $emailNormalise = trim(strtolower($email));

        $sql = 'SELECT COUNT(*) FROM reservation 
                 WHERE TRIM(LOWER(email)) = :email 
                 AND statut = :statut 
                 AND depart <= :jour';
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':email' => $emailNormalise,
            ':statut' => 'CONFIRMEE',
            ':jour' => $jour,
        ]);

        return (int) $stmt->fetchColumn();
    }
}
