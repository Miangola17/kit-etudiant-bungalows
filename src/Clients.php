<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Gestion des clients et de leur historique de sejours.
 */
final class Clients
{
    /**
     * Compte le nombre de sejours termines d'un client.
     * Un sejour termine est une reservation CONFIRMEE dont le depart est a la date du jour ou avant.
     * L'email est compare en ignorant les majuscules et les espaces autour.
     *
     * @param PDO $db Connexion a la base
     * @param string $email Email du client
     * @param string $jour Date du jour (pour determiner si un sejour est termine)
     * @return int Nombre de sejours termines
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
