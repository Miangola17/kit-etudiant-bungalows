<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Validation d'une demande de sejour.
 */
final class Validation
{
    /**
     * Verifie une demande de sejour et retourne la liste des erreurs.
     *
     * @param array $bungalow Donnees du bungalow (id, nom, capacite, prix_base)
     * @param array $demande Donnees de la demande (arrivee, depart, adultes, enfants)
     * @param string $jour Date du jour
     * @return array Liste des messages d'erreur
     */
    public static function verifier(array $bungalow, array $demande, string $jour): array
    {
        $erreurs = [];

        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];
        $adultes = $demande['adultes'];
        $enfants = $demande['enfants'];

        // R1 : Les dates doivent etre de vraies dates au format AAAA-MM-JJ
        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivee n'est pas une date valide (format AAAA-MM-JJ requis)";
            return $erreurs; // Si date invalide, on affiche seulement cette erreur
        }
        if (Dates::lire($depart) === null) {
            $erreurs[] = "La date de depart n'est pas une date valide (format AAAA-MM-JJ requis)";
            return $erreurs;
        }

        // R1 : L'arrivee ne doit pas etre dans le passe (aujourd'hui c'est ok)
        if (Dates::ecartJours($arrivee, $jour) < 0) {
            $erreurs[] = "La date d'arrivee ne peut pas etre dans le passe";
        }

        // R1 : Le depart doit etre strictement apres l'arrivee
        if (Dates::ecartJours($arrivee, $depart) <= 0) {
            $erreurs[] = "La date de depart doit etre apres la date d'arrivee";
        }

        // R1 : 30 nuits maximum
        $nbNuits = count(Dates::nuits($arrivee, $depart));
        if ($nbNuits > 30) {
            $erreurs[] = "Un sejour ne peut pas depasser 30 nuits";
        }

        // R1 : Au moins un adulte
        if ($adultes < 1) {
            $erreurs[] = "Il faut au moins un adulte";
        }

        // R3 : Capacite : adultes + enfants/2 (arrondi au-dessus) <= places du bungalow
        $placesOccupees = $adultes + (int) ceil($enfants / 2);
        if ($placesOccupees > $bungalow['capacite']) {
            $erreurs[] = "Capacite depassee : $placesOccupees places pour {$bungalow['capacite']} disponibles";
        }

        return $erreurs;
    }
}
