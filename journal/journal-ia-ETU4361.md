# Journal d'usage de l'IA individuel

**Nom et prenom :** TODISOA Sandria
**Numero etudiant :** ETU4361
**Binôme avec :** Randriamiadana Njivaniaina Miangola (ETU4039)

## Regle

L'usage d'un assistant IA est **autorise, a condition de le declarer** dans ce journal. Vous restez responsable du code livre : vous devez pouvoir l'expliquer et le modifier en seance.

A declarer : chaque echange qui a influence le code, les jeux d'essai, la table de decision, les notes ou les reponses aux questions. Une ligne par echange important (pas par message). Si vous n'avez pas utilise d'IA, ecrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modele sous le nom `journal-ia-ETU` suivi de **votre** numero, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binome tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du depot public.

## Journal

| N° | Heure | Outil et modele | Demande (resume en une phrase) | Reponse : gardee, modifiee ou rejetee | Vos modifications | Verification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | 11h56 | chatgpt | Guide pour comprendre la structure du TP  | Gardee | Aucune modification | Lecture du tp-etudiant.md et TODO-binome.txt | c4f0d0c |
| 1 | 13h45 | SWE-1.6 | Creation des classes PHP (Disponibilite, Clients, Devis, Reservation, Tarif, Argent, Validation) + route POST /devis | Gardee | Code genere par IA ( structure des classes, requetes SQL, logique de calcul), le reste ecrit manuellement | Test navigateur : Ylang 11-18 dec = acceptable, Ylang 14-16 = occupe (deja reserve par Rasoa), correction condition de chevauchement | fa9abb0 |
| 2 | 14h51 | SWE-1.6 | Aide pour le calcul des sejours termines, des remises, de la taxe et de l'acompte | Gardee, puis completee manuellement | Exemples et resultats verifies manuellement en PHP | Rakoto, 5 nuits : remise 5 %, taxe 20 000 Ar, acompte 267 000 Ar; remises 10 % et 15 % a 7 et 14 nuits; pas de remise fidelite en haute saison; acompte egal au net a moins de 7 jours | 188cd23 |
| 3 | 15h10 | SWE-1.6 | Aide pour le devis complet et les questions 3 et 4 | Partiellement retenue | Reponses 3 et 4 redigees manuellement; aide IA limitee a la presentation du devis | Devis A-H et durees minimales verifies en PHP; A et D2 verifies dans le navigateur | f996c10 |
| 4 | 15h50 | SWE-1.6 | Aide  pour la route POST /reserver et la transaction immediate | Partiellement retenue | Code ecrit et integre principalement par moi; IA en appui ponctuel pour les verifications | Tests HTTP et SQLite : valeurs enregistrees, doublon et sejour court refuses, verrou immediat teste | b847343 |
| 5 | 16h08 | SWE-1.6 | Appui pour le script de concurrence, la reservation test Vanille et la question 7 | Partiellement retenue | J'ai choisi les cas, adapte et integre le code et redige la reponse; IA en appui ponctuel | `php concurrence.php` : double insert sans verrou, seconde demande refusee avec BEGIN IMMEDIATE; reservation n° 13 verifiee | ae84acb |

## Bilan personnel (trois a cinq lignes)

1. Un cas ou l'IA s'est trompee, et comment vous l'avez repere :
2. Une chose comprise grace a elle :
3. Une regle (R1 a R15) que vous savez maintenant expliquer sans elle :

## Declaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influence mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livre.
