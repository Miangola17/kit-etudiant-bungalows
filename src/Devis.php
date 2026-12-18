<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Calcul complet du devis d'un sejour.
 */
final class Devis
{
    /**
     * Calcule le devis complet d'un sejour.
     *
     * @param PDO $db Connexion a la base
     * @param array $bungalow Donnees du bungalow (id, nom, capacite, prix_base)
     * @param array $demande Donnees de la demande (arrivee, depart, adultes, enfants, email)
     * @param string $jour Date du jour
     * @return array Tableau contenant : nuits, sous_total, remise (type, pourcentage, montant), net, taxe, total, acompte, detail
     */
    public static function calculer(PDO $db, array $bungalow, array $demande, string $jour): array
    {
        $arrivee = $demande['arrivee'];
        $depart = $demande['depart'];
        $adultes = $demande['adultes'];
        $email = $demande['email'];
        $prixBase = $bungalow['prix_base'];

        // Liste des nuits et prix de chaque nuit
        $detail = Tarif::detailNuits($prixBase, $arrivee, $depart);
        $nuits = count($detail);

        // Sous-total = somme des prix des nuits
        $sousTotal = array_sum(array_column($detail, 1));

        // Remise de longue duree
        $remiseLongueDuree = 0;
        $typeRemiseLongueDuree = '';
        if ($nuits >= 14) {
            $remiseLongueDuree = 15;
            $typeRemiseLongueDuree = 'longue duree 15 %';
        } elseif ($nuits >= 7) {
            $remiseLongueDuree = 10;
            $typeRemiseLongueDuree = 'longue duree 10 %';
        }

        // Remise de fidelite (ne s'applique PAS si au moins une nuit est de haute saison)
        $remiseFidelite = 0;
        $typeRemiseFidelite = '';
        $aHauteSaison = false;
        foreach ($detail as [$nuit, $prix]) {
            if (Tarif::estHauteSaison($nuit)) {
                $aHauteSaison = true;
                break;
            }
        }

        if (!$aHauteSaison) {
            $sejoursTermines = Clients::sejoursTermines($db, $email, $jour);
            if ($sejoursTermines >= 5) {
                $remiseFidelite = 8;
                $typeRemiseFidelite = 'fidelite 8 %';
            } elseif ($sejoursTermines >= 2) {
                $remiseFidelite = 5;
                $typeRemiseFidelite = 'fidelite 5 %';
            }
        }

        // On garde la plus forte remise (en cas d'egalite, longue duree gagne)
        if ($remiseLongueDuree >= $remiseFidelite) {
            $pourcentageRemise = $remiseLongueDuree;
            $typeRemise = $typeRemiseLongueDuree;
        } else {
            $pourcentageRemise = $remiseFidelite;
            $typeRemise = $typeRemiseFidelite;
        }

        $montantRemise = $pourcentageRemise > 0 ? Argent::arrondi($sousTotal, $pourcentageRemise) : 0;

        // Net = sous-total - remise
        $net = $sousTotal - $montantRemise;

        // Taxe de sejour : 2 000 Ar par adulte et par nuit, max 7 nuits
        $nuitsTaxe = min($nuits, 7);
        $taxe = $adultes * 2000 * $nuitsTaxe;

        // Total = net + taxe
        $total = $net + $taxe;

        // Acompte : 30% du net arrondi au millier superieur, ou tout le net si arrivee dans moins de 7 jours
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);
        if ($joursAvantArrivee < 7) {
            $acompte = $net;
        } else {
            $acompte = min(Argent::arrondiMillierSup(Argent::arrondi($net, 30)), $net);
        }

        return [
            'nuits' => $nuits,
            'sous_total' => $sousTotal,
            'remise' => [
                'type' => $typeRemise,
                'pourcentage' => $pourcentageRemise,
                'montant' => $montantRemise,
            ],
            'net' => $net,
            'taxe' => $taxe,
            'total' => $total,
            'acompte' => $acompte,
            'detail' => $detail,
        ];
    }
}
