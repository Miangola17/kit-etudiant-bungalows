<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;
use Bungalows\Dates;
use Bungalows\Devis;
use Bungalows\Reservation;
use Bungalows\ReservationRefusee;
use Bungalows\Recherche;
use Bungalows\Validation;

Flight::set('flight.views.path', __DIR__ . '/../app/views');

function page(array $extra = []): void
{
    $db = Base::ouvrir();
    Flight::render('accueil', $extra + [
        'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
        'reservations' => $db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
        'jour' => jourDuFormulaire(),
        'saisie' => [],
        'resultat' => null,
        'message' => null,
    ]);
}

function demande(): array
{
    $d = Flight::request()->data;
    return [
        'id_bungalow' => (int) $d->id_bungalow,
        'nom_client' => trim((string) $d->nom_client),
        'email' => trim((string) $d->email),
        'arrivee' => (string) $d->arrivee,
        'depart' => (string) $d->depart,
        'adultes' => (int) $d->adultes,
        'enfants' => (int) $d->enfants,
    ];
}

function jourDuFormulaire(): string
{
    $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
    return $jour !== '' ? $jour : date('Y-m-d');
}

Flight::route('GET /', fn () => page());

// Route POST /devis - Niveau 1 : validation et disponibilité
Flight::route('POST /devis', function () {
    $db = Base::ouvrir();
    $demande = demande();
    $jour = jourDuFormulaire();

    $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = :id');
    $stmt->execute([':id' => $demande['id_bungalow']]);
    $bungalow = $stmt->fetch();

    $erreurs = Validation::refus($db, $bungalow === false ? null : $bungalow, $demande, $jour);

    if (empty($erreurs)) {
        $devis = Devis::calculer($db, $bungalow, $demande, $jour);
        $devis['reservable'] = true;
        page([
            'saisie' => $demande,
            'resultat' => $devis,
        ]);
    } else {
        page([
            'saisie' => $demande,
            'resultat' => ['erreurs' => $erreurs],
        ]);
    }
});

Flight::route('POST /reserver', function () {
    $demande = demande();
    $jour = jourDuFormulaire();

    try {
        $id = Reservation::reserver(Base::ouvrir(), $demande, $jour);
    } catch (ReservationRefusee $e) {
        page([
            'saisie' => $demande,
            'resultat' => ['erreurs' => $e->erreurs],
        ]);
        return;
    }

    page([
        'message' => ['type' => 'ok', 'texte' => 'Réservation n° ' . $id . ' confirmée.'],
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    $r = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    $ar = fn (int $n) => number_format($n, 0, ',', ' ') . ' Ar';
    page(['message' => $r['ok']
        ? ['type' => 'ok', 'texte' => 'Réservation n° ' . $id . ' annulée. Pénalité ' . $r['pourcentage'] . ' % : '
            . $ar($r['penalite']) . ', remboursement : ' . $ar($r['remboursement']) . ', reste dû : ' . $ar($r['reste_du']) . '.']
        : ['type' => 'erreur', 'texte' => $r['erreur']]]);
});

Flight::route('POST /libre', function () {
    $d = Flight::request()->data;
    $id = (int) $d->id_bungalow;
    $nuits = (int) $d->nuits;
    $debut = (string) $d->debut;
    if (Dates::lire($debut) === null || $nuits < 1 || $nuits > Validation::NUITS_MAX) {
        page(['message' => ['type' => 'erreur', 'texte' => 'Recherche impossible : date de début ou nombre de nuits (1 à ' . Validation::NUITS_MAX . ') invalide.']]);
        return;
    }
    $arrivee = Recherche::prochaineArrivee(Base::ouvrir(), $id, $nuits, $debut);
    page(['message' => ['type' => 'ok', 'texte' => $arrivee === null
        ? 'Prochaine arrivée libre pour ' . $nuits . ' nuits à partir du ' . $debut . ' : aucune (horizon d\'un an).'
        : 'Prochaine arrivée libre pour ' . $nuits . ' nuits à partir du ' . $debut . ' : ' . $arrivee . ' (départ ' . Dates::ajouter($arrivee, $nuits) . ').']]);
});

Flight::start();
