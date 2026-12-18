<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Calcul des tarifs selon la saison et le week-end.
 */
final class Tarif
{
    public static function coefSaison(string $nuit): int
    {
        if (self::estHauteSaison($nuit)) {
            return 150;
        }
        return self::estSaisonMoyenne($nuit) ? 120 : 100;
    }

    /**
     * Determine si une nuit est en haute saison.
     * Haute saison : 15 juillet au 15 septembre, et 15 decembre au 5 janvier.
     */
    public static function estHauteSaison(string $nuit): bool
    {
        $mois = (int) substr($nuit, 5, 2);
        $jour = (int) substr($nuit, 8, 2);

        return ($mois === 7 && $jour >= 15)
            || $mois === 8
            || ($mois === 9 && $jour <= 15)
            || ($mois === 12 && $jour >= 15)
            || ($mois === 1 && $jour <= 5);
    }

    /**
     * Determine si une nuit est en saison moyenne.
     * Saison moyenne : 1er mai au 14 juillet, et 16 septembre au 30 novembre.
     */
    public static function estSaisonMoyenne(string $nuit): bool
    {
        $mois = (int) substr($nuit, 5, 2);
        $jour = (int) substr($nuit, 8, 2);

        return $mois === 5
            || $mois === 6
            || ($mois === 7 && $jour <= 14)
            || ($mois === 9 && $jour >= 16)
            || $mois === 10
            || $mois === 11;
    }

    public static function estWeekEnd(string $nuit): bool
    {
        $jour = (int) Dates::lire($nuit)->format('N');
        return $jour === 5 || $jour === 6;
    }

    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $weekEnd = self::estWeekEnd($nuit) ? 120 : 100;
        return intdiv($prixBase * self::coefSaison($nuit) * $weekEnd + 5000, 10000);
    }

    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $moisJour = substr($nuit, 5);
            if ($moisJour >= '12-24' || $moisJour <= '01-01') {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }
}
