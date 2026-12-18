# Notes du binôme

**Binôme :** Miangola RANDRIAMIADANA (A) et Sandria TODISOA (B)
**Groupe / classe :** A L3

## Repartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

## Architecture choisie

Classes creees dans `src/` et role de chacune (une ligne par classe).

## Cas limites reperes (au moins 5)

| N° | Exigence | Cas limite | Decision prise | Comment verifie |
|---|---|---|---|---|
| 1 | | | | |

## Table de decision de l'annulation

| Jours avant l'arrivee | Hors haute saison | Haute saison |
|---|---|---|
| | | |

## Reponses aux questions

1. La condition c'est : arrivee < depart AND depart > arrivee. En fait il faut que l'arrivee de la nouvelle demande soit avant le depart de l'autre, et que le depart de la nouvelle demande soit apres l'arrivee de l'autre. Si les deux periodes se touchent juste (par exemple 10-14 et 14-16) c'est pas un chevauchement.

2. Dans la vraie vie, quand un client quitte un hotel le matin, le menage peut nettoyer la chambre et un autre client peut arriver l'apres-midi. Ils sont pas la en meme temps donc c'est pas un probleme. C'est comme ca que ca marche dans les hotels et les locations de vacances.

3. Non cumulable ca veut dire que les deux remises existent mais on peut pas les avoir en meme temps, on prend la plus forte. Dans l'exemple C, le client a 8% de fidelite et 10% de longue duree, mais on garde que 10% parce que c'est plus fort. Non applicable ca veut dire que la remise existe pas du tout pour cette situation. Dans l'exemple E, c'est en haute saison donc la remise de fidelite ne s'applique pas, meme si le client a des sejours passes.

4. La taxe c'est 2 000 Ar par adulte et par nuit, mais maximum 7 nuits. Dans l'exemple F, il y a 14 nuits et 2 adultes, donc 2 * 2000 * 7 = 28 000 Ar. Les 7 nuits au-dela de 7 ne sont pas comptees pour la taxe. 

7. Sans verrou : A verifie la disponibilite et voit « libre »; B fait la meme verification et voit aussi « libre »; A insere; B insere; deux reservations se chevauchent. Avec BEGIN IMMEDIATE : A prend le verrou d'ecriture avant de verifier; B ne peut pas commencer sa transaction et SQLite la refuse avec SQLITE_BUSY; A insere puis fait COMMIT; si B retente, son controle voit la reservation confirmee et la refuse. Ainsi, une seule reservation est enregistree.

## Bogue le plus instructif

Cinq lignes : le symptome, la cause, la correction.
