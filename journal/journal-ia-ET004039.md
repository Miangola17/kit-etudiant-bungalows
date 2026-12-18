# Journal d'usage de l'IA individuel

**Nom et prénom :** RANDRIAMIADANA Njivaniaina Miangola
**Numéro étudiant :** ETU004039
**Binôme avec :** TODISOA Sandria (ETU004361)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 | 11h30 | Claude | Refuser le 30 fevrier et `2027-2-5` | Gardee | Lecture stricte avec `Dates::lire` | 30 fevrier : refus seul | `326c8f0` |
| 2 | 13h35 | Claude | Controler sejour minimal et occupe seulement si la demande est valide | Gardee | `return` si `verifier` trouve une erreur, sinon les 2 refus dans la meme liste | Ylang 14 → 16/07/2027 occupe : 2 refus ensemble | `f89448d` |
| 3 | 14h00 | Claude | Table des penalites avec seuils doubles en haute saison | Gardee | Seuils ×2 seulement si la nuit d'arrivee est en haute saison | Vanille aout annulee le 28/07 : 70 % ; le 07/08 : 100 % | `806c3ed` |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré : 
-elle a ecrit « script de 39 essais : 39/39 » dans mon journal, mais ce script de test n'etait pas dans le depot, personne ne pouvait le verifier. J'ai mis des cas que j'ai testes moi-meme : annulation Rakoto au 03/01/2027 (penalite 136 800, remb. 200) et Vanille vendredi 5/02 = 216 000.

2. Une chose comprise grâce à elle : 
-dans Dates::lire, PHP accepte 2027-02-30 et le transforme en 2027-03-02. Le test `$d->format('Y-m-d') !== $texte` compare la date relue au texte de depart : si c'est different, la date est refusee. Ca refuse aussi 2027-2-5.

3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle : 
-R14. Dans Annulation::pourcentagePenalite, `$f = Tarif::estHauteSaison($arrivee) ? 2 : 1` regarde seulement la nuit d'arrivee, puis les seuils deviennent `14 * $f`, `7 * $f`, `2 * $f`. 13 jours avant : 30 % pour une arrivee le 14 juillet, 70 % pour le 15 juillet.

## Déclaration

- [x] Ce journal est complet : tous les usages de l'IA qui ont influencé mon travail y figurent.
- [ ] Je peux expliquer l'ensemble du code livré.
