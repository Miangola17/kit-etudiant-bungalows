<?php
declare(strict_types=1);

namespace Bungalows;

use DateTimeImmutable;

final class Dates
{
    public static function lire(string $texte): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($d === false || $d->format('Y-m-d') !== $texte) {
            return null;
        }
        return $d;
    }

    public static function ecartJours(string $de, string $a): int
    {
        return (int) self::lire($de)->diff(self::lire($a))->format('%r%a');
    }

    public static function ajouter(string $date, int $jours): string
    {
        return self::lire($date)->modify(($jours >= 0 ? '+' : '') . $jours . ' day')->format('Y-m-d');
    }

    public static function nuits(string $arrivee, string $depart): array
    {
        $liste = [];
        for ($n = $arrivee; $n < $depart; $n = self::ajouter($n, 1)) {
            $liste[] = $n;
        }
        return $liste;
    }
}
