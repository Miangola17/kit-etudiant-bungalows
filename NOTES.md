# Notes du binôme

**Binôme :** Miangola RANDRIAMIADANA (A) et Sandria TODISOA (B)
**Groupe / classe :** A L3

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande R1, R3, R4 (`Validation::verifier`) | Disponibilité R2 (`Disponibilite::estLibre`), route `POST /devis`, questions 1 et 2 |
| 2 | Saisons, week-end, prix des nuits, séjour minimal R5 à R7 (`Tarif`, `Argent`), ordre des refus | Remises, taxe, acompte R8 à R12 (`Clients`, `Devis`), questions 3 et 4 |
| 3 | Annulation R13, R14 (`Annulation`, route `POST /annuler/@id`), table des pénalités, questions 5 et 6 | Réservation sûre R9, R15 (`Reservation`, route `POST /reserver`, `concurrence.php`), question 7 |

## Architecture choisie

Classes créées dans `src/` et rôle de chacune (une ligne par classe).

## Cas limites repérés (au moins 5)

| N° | Exigence | Cas limite | Décision prise | Comment vérifié |
|---|---|---|---|---|
| 1 | | | | |

## Table de décision de l'annulation

| Jours avant l'arrivée | Hors haute saison | Haute saison |
|---|---|---|
| 28 ou plus | 0 % | 0 % |
| 14 à 27 | 0 % | 30 % |
| 7 à 13 | 30 % | 70 % |
| 4 à 6 | 70 % | 70 % |
| 2 à 3 | 70 % | 100 % |
| 0 ou 1, ou arrivée dépassée | 100 % | 100 % |

Haute saison = la nuit d'arrivée seulement (coefficient 150) : les seuils 14 / 7 / 2 deviennent 28 / 14 / 4.
Pénalité = net × pourcentage, arrondie. Remboursement = max(0, versé − pénalité). Reste dû = max(0, pénalité − versé).

## Réponses aux questions

1. 
2. 
3. 
4. 
5. Le 14 juillet 2027 est en saison moyenne, le 15 juillet 2027 en haute saison. Seule la nuit d'arrivée décide (R14) : pour le 15, les seuils sont doublés (28 / 14 / 4 jours). 13 jours avant, on est donc dans la tranche 7 à 13 jours pour le 14 (30 %), mais dans la tranche 4 à 13 jours pour le 15 (70 %).
6. Avec un `DELETE`, la gérante perdrait la trace de l'annulation : la pénalité encaissée et le remboursement dû au client, et la date d'annulation. Elle perdrait aussi l'historique du client (qui a réservé, quand, pour combien). Avec le statut `ANNULEE`, la ligne reste mais ne bloque plus le bungalow, car la disponibilité ne compte que les réservations `CONFIRMEE`.

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
