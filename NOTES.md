# Notes du binôme

**Binôme :** Miangola RANDRIAMIADANA (A) et Sandria TODISOA (B)
**Groupe / classe :** A L3

## Répartition du travail

| Niveau | Personne A | Personne B |
|---|---|---|
| 1 | | |
| 2 | | |
| 3 | | |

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

## Bogue le plus instructif

Cinq lignes : le symptôme, la cause, la correction.
