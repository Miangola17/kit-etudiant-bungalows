<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use Bungalows\Annulation;
use Bungalows\Base;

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

Flight::route('POST /annuler/@id', function (string $id) {
    $r = Annulation::annuler(Base::ouvrir(), (int) $id, jourDuFormulaire());
    $ar = fn (int $n) => number_format($n, 0, ',', ' ') . ' Ar';
    page(['message' => $r['ok']
        ? ['type' => 'ok', 'texte' => 'Réservation n° ' . $id . ' annulée. Pénalité ' . $r['pourcentage'] . ' % : '
            . $ar($r['penalite']) . ', remboursement : ' . $ar($r['remboursement']) . ', reste dû : ' . $ar($r['reste_du']) . '.']
        : ['type' => 'erreur', 'texte' => $r['erreur']]]);
});

Flight::start();
