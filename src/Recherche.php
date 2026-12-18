<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Recherche
{
    const HORIZON = 365;

    public static function prochaineArrivee(PDO $db, int $idBungalow, int $nuits, string $debut): ?string
    {
        for ($i = 0; $i <= self::HORIZON; $i++) {
            $arrivee = Dates::ajouter($debut, $i);
            if (Disponibilite::estLibre($db, $idBungalow, $arrivee, Dates::ajouter($arrivee, $nuits))) {
                return $arrivee;
            }
        }
        return null;
    }
}
