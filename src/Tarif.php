<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Calcul des tarifs selon la saison et le week-end.
 */
final class Tarif
{
    /**
     * Détermine si une nuit est en haute saison.
     * Haute saison : 15 juillet au 15 septembre, et 15 décembre au 5 janvier.
     *
     * @param string $nuit Date de la nuit (AAAA-MM-JJ)
     * @return bool true si haute saison
     */
    public static function estHauteSaison(string $nuit): bool
    {
        $mois = (int) substr($nuit, 5, 2);
        $jour = (int) substr($nuit, 8, 2);

        // 15 juillet (07-15) au 15 septembre (09-15)
        if ($mois === 7 && $jour >= 15) return true;
        if ($mois === 8) return true;
        if ($mois === 9 && $jour <= 15) return true;

        // 15 décembre (12-15) au 5 janvier (01-05)
        if ($mois === 12 && $jour >= 15) return true;
        if ($mois === 1 && $jour <= 5) return true;

        return false;
    }

    /**
     * Détermine si une nuit est en saison moyenne.
     * Saison moyenne : 1er mai au 14 juillet, et 16 septembre au 30 novembre.
     *
     * @param string $nuit Date de la nuit (AAAA-MM-JJ)
     * @return bool true si saison moyenne
     */
    public static function estSaisonMoyenne(string $nuit): bool
    {
        $mois = (int) substr($nuit, 5, 2);
        $jour = (int) substr($nuit, 8, 2);

        // 1er mai au 14 juillet
        if ($mois === 5) return true;
        if ($mois === 6) return true;
        if ($mois === 7 && $jour <= 14) return true;

        // 16 septembre au 30 novembre
        if ($mois === 9 && $jour >= 16) return true;
        if ($mois === 10) return true;
        if ($mois === 11) return true;

        return false;
    }

    /**
     * Calcule le prix d'une nuit selon la saison et le week-end.
     *
     * @param int $prixBase Prix de base du bungalow
     * @param string $nuit Date de la nuit (AAAA-MM-JJ)
     * @return int Prix de la nuit en ariary
     */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        // Coefficient saison : 150% haute, 120% moyenne, 100% basse
        if (self::estHauteSaison($nuit)) {
            $saison = 150;
        } elseif (self::estSaisonMoyenne($nuit)) {
            $saison = 120;
        } else {
            $saison = 100;
        }

        // Coefficient week-end : 120% si vendredi ou samedi
        $jourSemaine = (int) date('N', strtotime($nuit)); // 1=lundi, 5=vendredi, 6=samedi
        $weekend = ($jourSemaine === 5 || $jourSemaine === 6) ? 120 : 100;

        // Prix = base × saison% × week-end% / 10 000
        return self::arrondi($prixBase * $saison * $weekend, 10000);
    }

    /**
     * Calcule le détail nuit par nuit d'un séjour.
     *
     * @param int $prixBase Prix de base du bungalow
     * @param string $arrivee Date d'arrivée
     * @param string $depart Date de départ
     * @return array Liste des paires [nuit, prix]
     */
    public static function detailNuits(int $prixBase, string $arrivee, string $depart): array
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $detail = [];
        foreach ($nuits as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    /**
     * Détermine le séjour minimal requis.
     * 5 nuits si au moins une nuit entre 24 décembre et 1er janvier.
     * 3 nuits si au moins une nuit en haute saison.
     * Sinon 1 nuit.
     *
     * @param string $arrivee Date d'arrivée
     * @param string $depart Date de départ
     * @return int Nombre minimum de nuits (1, 3 ou 5)
     */
    public static function sejourMinimal(string $arrivee, string $depart): int
    {
        $nuits = Dates::nuits($arrivee, $depart);
        $aNoel = false;
        $aHauteSaison = false;

        foreach ($nuits as $nuit) {
            $mois = (int) substr($nuit, 5, 2);
            $jour = (int) substr($nuit, 8, 2);

            // 24 décembre au 1er janvier (inclus)
            if (($mois === 12 && $jour >= 24) || ($mois === 1 && $jour <= 1)) {
                $aNoel = true;
            }

            if (self::estHauteSaison($nuit)) {
                $aHauteSaison = true;
            }
        }

        if ($aNoel) return 5;
        if ($aHauteSaison) return 3;
        return 1;
    }

    /**
     * Arrondi à l'entier le plus proche (0,5 vers le haut).
     *
     * @param int $valeur Valeur à arrondir
     * @param int $diviseur Diviseur
     * @return int Valeur arrondie
     */
    private static function arrondi(int $valeur, int $diviseur): int
    {
        return intdiv($valeur + $diviseur / 2, $diviseur);
    }
}
