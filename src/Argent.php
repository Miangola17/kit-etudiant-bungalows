<?php
declare(strict_types=1);

namespace Bungalows;

final class Argent
{
    public static function arrondi(int $valeur, int $pourcentage): int
    {
        return intdiv($valeur * $pourcentage + 50, 100);
    }
}
