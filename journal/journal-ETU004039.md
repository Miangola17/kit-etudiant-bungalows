# Journal de bord individuel

**Nom et prénom :** RANDRIAMIADANA Njivaniaina Miangola
**Numéro étudiant :** ETU004039
**Binôme avec :** TODISOA Sandria (ETU004361)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 11h45 | 1, 2, 3 | Écriture des fonctions convenues avec Sandria | `326c8f0` | Annulation Rakoto au 03/01/2027 : penalite 136 800, remb. 200 ; Vanille ven. 5/02 = 216 000 | Saison comparee sur « MM-JJ » pour passer le 31/12 |
| 2 | 18/12 12h05 | 1 | Vérification des contrôles R1, R3, R4 | `326c8f0` | Ylang 2/1 : refus capacite ; 30 février : refus date seule | Date invalide : return immediat, seule cette erreur affichee |
| 3 | 18/12 12h09 | 2 | Arrondi de l'acompte au millier supérieur | `89e057f` | Acompte A : 184 000 ; F : 944 000 | Sans float : `intdiv(valeur + 999, 1000)` |
| 4 | 18/12 13h24 | 2 | Refus « sejour trop court » (R7) | `ed906bd` | Vanille 24 → 27/12/2027 : refus ; 20 → 23/12/2027 : accepte | Le jour du depart n'est pas une nuit : 20 → 24/12 accepte |
| 5 | 18/12 13h39 | 2 | Ordre des refus : sejour minimal et occupe seulement si demande valide | `f89448d` | Ylang 14 → 16/07/2027 occupe : 2 refus ensemble ; 30 fevrier : refus date seule | Demande invalide : return avant sejour minimal et occupe |
| 6 | 18/12 14h01 | 3 | Table des penalites dans NOTES.md | `806c3ed` | 13 jours avant : 30 % hors haute saison, 70 % en haute saison | Seuils ×2 si la nuit d'arrivee est en haute saison |
| 7 | 18/12 14h05 | 3 | Verification de l'annulation (R13, R14) et de la route /annuler | `326c8f0` | Rakoto au 03/01/2027 : pénalité 136 800, remb. 200 ; Vanille août annulée le 07/08 : 100 % | UPDATE du statut en ANNULEE, jamais de DELETE |
| 8 | 18/12 14h08 | 3 | Reponses aux questions 5 et 6 | `2dcf5fd` | Arrivee 14/07 et 15/07 annulee 13 jours avant : 30 % et 70 % | |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `c4f0d0c` | Tarif.php et Argent.php écrits en double (ce sont mes fichiers) ; arrondi au millier avec ceil() donc float | `17b5606` |
| 2 | `f996c10` | Exemple E : remise vide affichée « aucune », il manque « (haute saison) » pour la distinguer d'une absence de remise | |
| 3 | `fa9abb0` | `Reservation::reserver` : `beginTransaction()` au lieu de `BEGIN IMMEDIATE`, et route `/reserver` pas encore ajoutée | `b847343` |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau1` | `6a47c05` |
| 2 | `niveau2` | `4c610d5` |
| 3 | `niveau3` | `4693813` |
