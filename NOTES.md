# Notes du binôme

**Binôme :** Miangola RANDRIAMIADANA (A) et Sandria TODISOA (B)
**Groupe / classe :** A L3

## Repartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | Validation de la demande R1, R3, R4 (`Validation::verifier`) | Disponibilité R2 (`Disponibilite::estLibre`), route `POST /devis`, questions 1 et 2 |
| 2 | Saisons, week-end, prix des nuits, séjour minimal R5 à R7 (`Tarif`, `Argent`), ordre des refus | Remises, taxe, acompte R8 à R12 (`Clients`, `Devis`), questions 3 et 4 |
| 3 | Annulation R13, R14 (`Annulation`, route `POST /annuler/@id`), table des pénalités, questions 5 et 6 | Réservation sûre R9, R15 (`Reservation`, route `POST /reserver`, `concurrence.php`), question 7 |

## Architecture choisie

Classes creees dans `src/` et role de chacune (une ligne par classe).

## Cas limites reperes (au moins 5)

| N° | Exigence | Cas limite | Decision prise | Comment verifie |
|---|---|---|---|---|
| 1 | R1 dates valides | `2027-02-30` ou `2027-2-5` | Refus « Date invalide » seul, sans les autres erreurs (`Dates::lire` strict) | Formulaire : seul ce message s'affiche |
| 2 | R2 chevauchement | Ylang 16 → 18/01/2027, Rasoa part le 16 | Accepte : le jour du depart n'est pas une nuit (`depart > :arrivee`) | Jeu d'essai du niveau 1 : accepte |
| 3 | R5 haute saison | Sejour qui passe le 31/12 (exemple H, 28/12 → 03/01) | Saison comparee sur « MM-JJ », donc 31/12 et 01/01 sont en haute saison | Exemple H : sous-total 1 728 000 |
| 4 | R7 sejour minimal | 20 → 24/12 : le 24 est le jour du depart, pas une nuit | Accepte ; 24 → 27/12 refuse (5 nuits minimum) | Exemples « Sejour minimal » du sujet |
| 5 | R3 capacite | 3 enfants | Un enfant = une demi-place arrondie au-dessus : 3 enfants = 2 places | Vanille 2 adultes + 5 enfants : refus capacite |
| 6 | R12 acompte | Arrivee dans moins de 7 jours (exemple G) | Le net entier est demande, pas 30 % | Exemple G : acompte 2 340 000 |
| 7 | R14 annulation | Arrivee le 14/07 ou le 15/07, annulee 13 jours avant | Seule la nuit d'arrivee decide : 30 % le 14, 70 % le 15 (seuils doubles) | Annulation avec la date du jour changee |
| 8 | R13 annulation | Sejour deja termine ou deja annule | Annulation refusee, la ligne n'est pas modifiee | Bouton « Annuler » sur la reservation n° 1 au 18/12/2026 |

## Table de decision de l'annulation

| Jours avant l'arrivee | Hors haute saison | Haute saison |
|---|---|---|
| 28 ou plus | 0 % | 0 % |
| 14 à 27 | 0 % | 30 % |
| 7 à 13 | 30 % | 70 % |
| 4 à 6 | 70 % | 70 % |
| 2 à 3 | 70 % | 100 % |
| 0 ou 1, ou arrivée dépassée | 100 % | 100 % |

Haute saison = la nuit d'arrivée seulement (coefficient 150) : les seuils 14 / 7 / 2 deviennent 28 / 14 / 4.
Pénalité = net × pourcentage, arrondie. Remboursement = max(0, versé − pénalité). Reste dû = max(0, pénalité − versé).

## Reponses aux questions

1. La condition c'est : arrivee < depart AND depart > arrivee. En fait il faut que l'arrivee de la nouvelle demande soit avant le depart de l'autre, et que le depart de la nouvelle demande soit apres l'arrivee de l'autre. Si les deux periodes se touchent juste (par exemple 10-14 et 14-16) c'est pas un chevauchement.

2. Dans la vraie vie, quand un client quitte un hotel le matin, le menage peut nettoyer la chambre et un autre client peut arriver l'apres-midi. Ils sont pas la en meme temps donc c'est pas un probleme. C'est comme ca que ca marche dans les hotels et les locations de vacances.

3. Non cumulable ca veut dire que les deux remises existent mais on peut pas les avoir en meme temps, on prend la plus forte. Dans l'exemple C, le client a 8% de fidelite et 10% de longue duree, mais on garde que 10% parce que c'est plus fort. Non applicable ca veut dire que la remise existe pas du tout pour cette situation. Dans l'exemple E, c'est en haute saison donc la remise de fidelite ne s'applique pas, meme si le client a des sejours passes.

4. La taxe c'est 2 000 Ar par adulte et par nuit, mais maximum 7 nuits. Dans l'exemple F, il y a 14 nuits et 2 adultes, donc 2 * 2000 * 7 = 28 000 Ar. Les 7 nuits au-dela de 7 ne sont pas comptees pour la taxe. 

5. Le 14 juillet 2027 est en saison moyenne, le 15 juillet 2027 en haute saison. Seule la nuit d'arrivée décide (R14) : pour le 15, les seuils sont doublés (28 / 14 / 4 jours). 13 jours avant, on est donc dans la tranche 7 à 13 jours pour le 14 (30 %), mais dans la tranche 4 à 13 jours pour le 15 (70 %).

6. Avec un `DELETE`, la gérante perdrait la trace de l'annulation : la pénalité encaissée et le remboursement dû au client, et la date d'annulation. Elle perdrait aussi l'historique du client (qui a réservé, quand, pour combien). Avec le statut `ANNULEE`, la ligne reste mais ne bloque plus le bungalow, car la disponibilité ne compte que les réservations `CONFIRMEE`.

7. Sans verrou : A verifie la disponibilite et voit « libre »; B fait la meme verification et voit aussi « libre »; A insere; B insere; deux reservations se chevauchent. Avec BEGIN IMMEDIATE : A prend le verrou d'ecriture avant de verifier; B ne peut pas commencer sa transaction et SQLite la refuse avec SQLITE_BUSY; A insere puis fait COMMIT; si B retente, son controle voit la reservation confirmee et la refuse. Ainsi, une seule reservation est enregistree.

## Bogue le plus instructif

Symptome : Ylang du 16 au 18 janvier 2027 etait refuse « occupe », alors que Rasoa part le 16 (le sujet dit accepte).
Le meme bogue faussait le bonus : prochaine arrivee libre pour 3 nuits a partir du 09/01 donnait le 17/01 au lieu du 16/01.
Cause : dans `Disponibilite::estLibre`, la condition etait `depart >= :arrivee` (commit `fa9abb0`), donc un depart le jour J bloquait une arrivee le jour J.
Correction : remettre `depart > :arrivee` (commit `ae84acb`) : le jour du depart n'est pas une nuit, donc les deux sejours n'ont aucune nuit en commun (R2).
Ce qu'on retient : une seule comparaison `>=` au lieu de `>` change la regle, il faut tester les bornes (arrivee le jour d'un depart).
