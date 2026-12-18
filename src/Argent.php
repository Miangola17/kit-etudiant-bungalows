<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Utilitaires de calcul monétaire avec arrondis sans virgule.
 */
final class Argent
{
    /**
     * Arrondi un pourcentage à l'entier le plus proche (0,5 vers le haut).
     *
     * @param int $valeur Valeur de base
     * @param int $pourcentage Pourcentage à appliquer
     * @return int Valeur arrondie
     */
    public static function arrondi(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }

    /**
     * Arrondit au millier d'ariary supérieur.
     *
     * @param int $valeur Valeur à arrondir
     * @return int Valeur arrondie au millier supérieur
     */
    public static function arrondiMillierSup(int $valeur): int
    {
        return (int) (ceil($valeur / 1000) * 1000);
    }
}
