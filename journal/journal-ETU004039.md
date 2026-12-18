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
| 2 | 18/12 12h10 | 1 | Vérification des contrôles R1, R3, R4 | `326c8f0` | Ylang 2/1 : refus capacité ; 30 février : refus date seule | |
| 3 | 18/12 12h09 | 2 | Arrondi de l'acompte au millier supérieur | `89e057f` | Acompte A : 184 000 ; F : 944 000 | Sans float : `intdiv(valeur + 999, 1000)` |
| 4 | 18/12 13h24 | 2 | Refus « séjour trop court » (R7) | `ed906bd` | Vanille 24 → 27/12/2027 : refus ; 20 → 23/12/2027 : accepté | |
| 5 | 18/12 13h30 | 2 | Ordre des refus : séjour minimal et occupé seulement si demande valide | | Ylang 14 → 16/07/2027 occupé : 2 refus ensemble ; 30 février : refus date seule | Marche après fusion avec la branche de Sandria |

## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | `c4f0d0c` | Tarif.php et Argent.php écrits en double (ce sont mes fichiers) ; arrondi au millier avec ceil() donc float | `17b5606` |
| 2 | `f996c10` | Exemple E : remise vide affichée « aucune », il manque « (haute saison) » pour la distinguer d'une absence de remise | |
| 3 | `fa9abb0` | `Reservation::reserver` : `beginTransaction()` au lieu de `BEGIN IMMEDIATE`, et route `/reserver` pas encore ajoutée | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau1` | `6a47c05` |
| 2 | `niveau2` | `4c610d5` |
| 3 | `niveau3` | `4693813` |
