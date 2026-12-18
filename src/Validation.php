<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Validation
{
    public const NUITS_MAX = 30;

    public static function verifier(?array $bungalow, array $demande, string $jour): array
    {
        if ($bungalow === null) {
            return ['Ce bungalow n\'existe pas.'];
        }

        $arrivee = (string) ($demande['arrivee'] ?? '');
        $depart = (string) ($demande['depart'] ?? '');

        if (Dates::lire($arrivee) === null || Dates::lire($depart) === null) {
            return ['Date invalide : les dates doivent être de vraies dates au format AAAA-MM-JJ.'];
        }

        $erreurs = [];

        if ($arrivee < $jour) {
            $erreurs[] = 'L\'arrivée ne peut pas être dans le passé.';
        }

        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits <= 0) {
            $erreurs[] = 'Le départ doit être après l\'arrivée.';
        } elseif ($nuits > self::NUITS_MAX) {
            $erreurs[] = 'Un séjour dure ' . self::NUITS_MAX . ' nuits au plus (' . $nuits . ' demandées).';
        }

        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);
        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte.';
        }
        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d\'enfants ne peut pas être négatif.';
        }

        $places = $adultes + intdiv(max(0, $enfants) + 1, 2);
        if ($places > (int) $bungalow['capacite']) {
            $erreurs[] = 'Capacité dépassée : ' . $places . ' places pour ' . $bungalow['capacite'] . '.';
        }

        return $erreurs;
    }

    public static function verifierSejourMinimal(string $arrivee, string $depart): array
    {
        $minimum = Tarif::sejourMinimal($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits < $minimum) {
            return ['Séjour trop court : ' . $minimum . ' nuits minimum pour ces dates (' . $nuits . ' demandées).'];
        }
        return [];
    }

    public static function refus(PDO $db, ?array $bungalow, array $demande, string $jour): array
    {
        $erreurs = self::verifier($bungalow, $demande, $jour);
        if ($erreurs) {
            return $erreurs;
        }

        $erreurs = self::verifierSejourMinimal($demande['arrivee'], $demande['depart']);
        if (!Disponibilite::estLibre($db, (int) $bungalow['id'], $demande['arrivee'], $demande['depart'])) {
            $erreurs[] = 'Bungalow occupé à ces dates.';
        }
        return $erreurs;
    }
}
