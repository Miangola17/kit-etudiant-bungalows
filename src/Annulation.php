<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Annulation
{
    public static function pourcentagePenalite(string $arrivee, string $jour): int
    {
        $jours = Dates::ecartJours($jour, $arrivee);
        $f = Tarif::estHauteSaison($arrivee) ? 2 : 1;

        if ($jours >= 14 * $f) {
            return 0;
        }
        if ($jours >= 7 * $f) {
            return 30;
        }
        if ($jours >= 2 * $f) {
            return 70;
        }
        return 100;
    }

    public static function annuler(PDO $db, int $id, string $jour): array
    {
        $req = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $req->execute([$id]);
        $r = $req->fetch();

        if ($r === false) {
            return ['ok' => false, 'erreur' => 'Réservation n° ' . $id . ' inconnue.'];
        }
        if ($r['statut'] === 'ANNULEE') {
            return ['ok' => false, 'erreur' => 'La réservation n° ' . $id . ' est déjà annulée.'];
        }
        if ($jour >= $r['depart']) {
            return ['ok' => false, 'erreur' => 'Le séjour n° ' . $id . ' est terminé : annulation impossible.'];
        }

        $pourcentage = self::pourcentagePenalite($r['arrivee'], $jour);
        $penalite = Argent::arrondi((int) $r['net'], $pourcentage);
        $verse = (int) $r['verse'];
        $remboursement = max(0, $verse - $penalite);
        $resteDu = max(0, $penalite - $verse);

        $maj = $db->prepare(
            "UPDATE reservation
                SET statut = 'ANNULEE', penalite = ?, remboursement = ?, annulee_le = ?
              WHERE id = ? AND statut = 'CONFIRMEE'"
        );
        $maj->execute([$penalite, $remboursement, $jour, $id]);

        return [
            'ok' => true,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => $remboursement,
            'reste_du' => $resteDu,
        ];
    }
}
