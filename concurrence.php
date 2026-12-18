<?php
declare(strict_types=1);

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Disponibilite;
use Bungalows\Reservation;
use Bungalows\ReservationRefusee;

function connexionTest(string $chemin): PDO
{
    $db = new PDO('sqlite:' . $chemin);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $db->exec('PRAGMA foreign_keys = ON');
    $db->exec('PRAGMA busy_timeout = 0');

    return $db;
}

function insererReservationTest(PDO $db, array $demande): void
{
    $stmt = $db->prepare(
        'INSERT INTO reservation
            (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
             statut, net, taxe, verse, cree_le)
         VALUES
            (:id_bungalow, :nom_client, :email, :arrivee, :depart, :adultes, :enfants,
             :statut, :net, :taxe, :verse, :cree_le)'
    );
    $stmt->execute([
        ':id_bungalow' => $demande['id_bungalow'],
        ':nom_client' => $demande['nom_client'],
        ':email' => $demande['email'],
        ':arrivee' => $demande['arrivee'],
        ':depart' => $demande['depart'],
        ':adultes' => $demande['adultes'],
        ':enfants' => $demande['enfants'],
        ':statut' => 'CONFIRMEE',
        ':net' => 100000,
        ':taxe' => 0,
        ':verse' => 30000,
        ':cree_le' => '2026-12-18',
    ]);
}

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$chemin = tempnam(sys_get_temp_dir(), 'bungalow-concurrence-');
if ($chemin === false) {
    throw new RuntimeException('Impossible de creer la base temporaire.');
}

$dbA = null;
$dbB = null;

try {
    $dbA = connexionTest($chemin);
    $dbA->exec(file_get_contents(__DIR__ . '/schema.sql'));
    $dbA->exec("INSERT INTO bungalow (id, nom, capacite, prix_base) VALUES (1, 'Test', 4, 100000)");
    $dbB = connexionTest($chemin);

    $sansVerrouA = [
        'id_bungalow' => 1,
        'nom_client' => 'Client A',
        'email' => 'a@example.mg',
        'arrivee' => '2027-02-20',
        'depart' => '2027-02-22',
        'adultes' => 2,
        'enfants' => 0,
    ];
    $sansVerrouB = $sansVerrouA;
    $sansVerrouB['nom_client'] = 'Client B';
    $sansVerrouB['email'] = 'b@example.mg';

    $aLibre = Disponibilite::estLibre($dbA, 1, $sansVerrouA['arrivee'], $sansVerrouA['depart']);
    $bLibre = Disponibilite::estLibre($dbB, 1, $sansVerrouB['arrivee'], $sansVerrouB['depart']);
    verifier($aLibre && $bLibre, 'Les deux connexions doivent voir le bungalow libre avant insertion.');
    insererReservationTest($dbA, $sansVerrouA);
    insererReservationTest($dbB, $sansVerrouB);

    $stmt = $dbA->prepare(
        'SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1 AND statut = :statut
         AND arrivee < :depart AND depart > :arrivee'
    );
    $stmt->execute([':statut' => 'CONFIRMEE', ':arrivee' => '2027-02-20', ':depart' => '2027-02-22']);
    verifier((int) $stmt->fetchColumn() === 2, 'Sans verrou, les deux insertions doivent creer un chevauchement.');
    echo "PASS sans verrou : les deux connexions voient le bungalow libre et creent deux reservations.\n";
    verifier(
        Disponibilite::estLibre($dbA, 1, '2027-02-22', '2027-02-24'),
        'Un depart le 22 et une arrivee le 22 ne doivent pas se chevaucher.'
    );
    echo "PASS limite de sejour : depart et arrivee le meme jour ne sont pas un conflit.\n";

    $avecVerrou = [
        'id_bungalow' => 1,
        'nom_client' => 'Client C',
        'email' => 'c@example.mg',
        'arrivee' => '2027-03-10',
        'depart' => '2027-03-12',
        'adultes' => 2,
        'enfants' => 0,
    ];
    $dbA->exec('BEGIN IMMEDIATE');
    verifier(
        Disponibilite::estLibre($dbA, 1, $avecVerrou['arrivee'], $avecVerrou['depart']),
        'La premiere connexion doit voir les dates libres.'
    );

    $bloqueeParVerrou = false;
    try {
        Reservation::reserver($dbB, $avecVerrou, '2026-12-18');
    } catch (ReservationRefusee $e) {
        $bloqueeParVerrou = str_contains($e->getMessage(), 'autre reservation est en cours');
    }
    verifier($bloqueeParVerrou, 'La seconde connexion doit etre refusee pendant le verrou immediat.');

    insererReservationTest($dbA, $avecVerrou);
    $dbA->exec('COMMIT');

    $refuseeApresCommit = false;
    try {
        Reservation::reserver($dbB, $avecVerrou, '2026-12-18');
    } catch (ReservationRefusee $e) {
        $refuseeApresCommit = in_array('Bungalow occupé à ces dates.', $e->erreurs, true);
    }
    verifier($refuseeApresCommit, 'Apres le COMMIT, la seconde reservation doit etre refusee comme occupee.');

    $stmt = $dbA->prepare(
        'SELECT COUNT(*) FROM reservation
         WHERE id_bungalow = 1 AND statut = :statut
         AND arrivee < :depart AND depart > :arrivee'
    );
    $stmt->execute([':statut' => 'CONFIRMEE', ':arrivee' => '2027-03-10', ':depart' => '2027-03-12']);
    verifier((int) $stmt->fetchColumn() === 1, 'Avec verrou, une seule reservation doit etre enregistree.');
    echo "PASS avec BEGIN IMMEDIATE : seconde demande bloquee, puis refusee apres le COMMIT; une reservation reste.\n";
} finally {
    $dbA = null;
    $dbB = null;
    if (is_file($chemin)) {
        unlink($chemin);
    }
    if (is_file($chemin . '-journal')) {
        unlink($chemin . '-journal');
    }
}
