<?php
declare(strict_types=1);

namespace Bungalows;

final class Argent
{
    public static function arrondi(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }

    public static function arrondiMillierSup(int $valeur): int
    {
        return intdiv($valeur + 999, 1000) * 1000;
    }
}
