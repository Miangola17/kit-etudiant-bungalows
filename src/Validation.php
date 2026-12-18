<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Validation d'une demande de sejour.
 */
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
        $adultes = (int) ($demande['adultes'] ?? 0);
        $enfants = (int) ($demande['enfants'] ?? 0);

        if (Dates::lire($arrivee) === null) {
            return ["La date d'arrivée n'est pas une date valide (format AAAA-MM-JJ requis)"];
        }
        if (Dates::lire($depart) === null) {
            return ["La date de départ n'est pas une date valide (format AAAA-MM-JJ requis)"];
        }

        $erreurs = [];
        if ($arrivee < $jour) {
            $erreurs[] = "La date d'arrivée ne peut pas être dans le passé";
        }

        $nbNuits = Dates::ecartJours($arrivee, $depart);
        if ($nbNuits <= 0) {
            $erreurs[] = 'La date de départ doit être après la date d’arrivée';
        } elseif ($nbNuits > self::NUITS_MAX) {
            $erreurs[] = 'Un séjour ne peut pas dépasser ' . self::NUITS_MAX . ' nuits';
        }

        if ($adultes < 1) {
            $erreurs[] = 'Il faut au moins un adulte';
        }
        if ($enfants < 0) {
            $erreurs[] = 'Le nombre d’enfants ne peut pas être négatif';
        }

        $placesOccupees = $adultes + intdiv(max(0, $enfants) + 1, 2);
        if ($placesOccupees > (int) $bungalow['capacite']) {
            $erreurs[] = 'Capacité dépassée : ' . $placesOccupees . ' places pour ' . $bungalow['capacite'] . ' disponibles';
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
