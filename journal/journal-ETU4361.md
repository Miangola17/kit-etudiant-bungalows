# Journal de bord individuel

**Nom et prenom :** TODISOA Sandria
**Numero etudiant :** ETU4361
**Binôme avec :** Randriamiadana Njivaniaina Miangola (ETU4039)

## Mode d'emploi

1. Copiez ce modele sous le nom `journal-ETU` suivi de **votre** numero, par exemple `journal/journal-ETU1234.md`. Chaque personne du binome tient **son propre** journal : deux fichiers, aucun conflit a la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tache, et un par relecture croisee).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caracteres du commit qui contient le travail decrit. Il n'est connu qu'apres le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du depot public.

Messages de commit : une phrase courte en francais, a l'infinitif ou au nom. Exemple : `Ajout du controle de capacite`.

## Journal

| N° | Date et heure | Niveau | Tache realisee | Hash du commit | Jeu d'essai verifie | Remarque |
|---|---|---|---|---|---|---|
| 0 | 18/12 11h56 | 1 | Ajout des classes de base (Disponibilite, Clients, Devis, Reservation, Tarif, Argent, Validation) + route POST /devis | c4f0d0c | Ylang 11→18 dec 2026 : demande acceptable |  |
| 1 | 18/12 13h45 | 1 | Correction condition de chevauchement pour regle "partir le 14 et arriver le 14 = pas de conflit" | fa9abb0 | Ylang 14-16 = occupe (deja reserve par Rasoa) | Condition : arrivee < depart AND depart > arrivee |
| 2 | 18/12 14h51 | 2 | Calcul des sejours termines, des remises, de la taxe et de l'acompte | 188cd23 | Rakoto, Vanille, 8-13 fev. : remise fidelite 5 %, taxe 20 000 Ar, acompte 267 000 Ar; sejours 7 et 14 nuits : remises 10 % et 15 %; haute saison : pas de fidelite; arrivee a moins de 7 jours : acompte = net | Tests PHP : email avec majuscules/espaces, 2 sejours termines retenus | Affichage du devis et du detail nuit par nuit reste a faire |
| 3 | 18/12 15h10 | 2 | Affichage du devis complet et du detail nuit par nuit; reponses aux questions 3 et 4 | f996c10 | Devis A-H; refus des sejours trop courts; prix des nuits du 4 fev., 5 fev. et 16 juil. | Questions 3 et 4 ajoutees dans NOTES.md; devis A et D2 affiches dans le navigateur |
| 4 | 18/12 15h50 | 3 | Route POST /reserver et enregistrement transactionnel | b847343 | POST valide : net 216 000 Ar, taxe 4 000 Ar, acompte 65 000 Ar; doublon et sejour trop court refuses | BEGIN IMMEDIATE; rollback teste apres refus et erreur SQL |
| 5 | 18/12 16h08 | 3 | Script de concurrence, reservation de test Vanille et reponse a la question 7 | ae84acb | Sans verrou, 2 connexions inserent; avec BEGIN IMMEDIATE, une seule reservation reste; reservation n° 13 : Vanille 10-15/08/2027, net 1 458 000 Ar, taxe 20 000 Ar, acompte 438 000 Ar | Depart et arrivee le meme jour acceptes; question 7 ajoutee dans NOTES.md |

## Relectures croisees

A la fin de chaque niveau, relisez le code de votre binome et notez ici une remarque.

| Niveau | Hash relu | Remarque faite a l'autre | Suite donnee (hash) |
|---|---|---|---|
| 1 | 6a47c05 | Code bien structure avec separation des methodes. Le calcul de capacite avec intdiv est correct. |  |
| 2 | 89e057f, ed906bd | Arrondi au millier sans float avec intdiv. Une demande invalide s'arrete avant les controles de sejour minimal et d'occupation; les deux refus sont cumules si necessaire. Cas A/F et durees minimales verifies. | |
| 3 | 806c3ed, 326c8f0, 2dcf5fd | La table des penalites distingue bien les cas hors haute saison et en haute saison. L'annulation conserve la reservation en statut ANNULEE, et les reponses aux questions 5 et 6 concordent avec les seuils testes. | Aucune correction demandee |

## Etiquettes de fin de niveau posees par moi

| Niveau | Etiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` | fa9abb0|
| 2 | `niveau-2` | f996c10|
| 3 | `niveau-3` |ae84acb |
