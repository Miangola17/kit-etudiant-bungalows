<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarif
{
    public static function coefSaison(string $nuit): int
    {
        $md = substr($nuit, 5);

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return 150;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return 120;
        }
        return 100;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefSaison($nuit) === 150;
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
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
            if (self::estHauteSaison($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }
}
