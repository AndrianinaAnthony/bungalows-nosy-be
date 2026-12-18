# Journal de bord individuel

**Nom et prénom :** RAMANANDRAISOA Andrianina Anthony
**Numéro étudiant :** ETU4108
**Binôme avec :** NOM Prénom (ETU0000)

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
| 1 | 18/12 11h00 | 1 | Réponses Q1 et Q2 dans NOTES.md | `f49c98c` | — | Condition de chevauchement vérifiée sur les 4 cas |
| 2 | 18/12  | 1 | `src/Validation.php` : dates (R1), capacité (R3), adulte et 30 nuits (R4) | `f49c98c` | Départ = arrivée : refus ; Ylang 2/1 : refus capacité ; 0 adulte : refus ; 10 fév→13 mars : refus >30 nuits ; 10→12 déc 2026 : refus passé | Date invalide `2027-02-30` testée avec `curl` ; `Dates::lire` refuse aussi `2027-2-5` |
| 3 | 18/12 13h15 | 1 | `src/Disponibilite.php` : requête SQL paramétrée (R2) + `ignorerId` | `f49c98c` | Ylang 14→16 jan : refus ; 13→15 jan : refus ; 16→18 jan : accepté ; Vanille 2→4 mars : refus fermeture ; 27 fév→1 mars : accepté | Bornes strictes `<` pour depart = arrivee |
| 4 | 18/12 14h00 | 1 | Route `POST /devis` dans `public/index.php` | `f49c98c` | 15 essais du niveau 1 | Tous reussis, dont 30 février via `curl` |
| 5 | 18/12 | 2 | Coefficient de saison (R5) | `c71a321` | 1er mai, 14 juillet, 15 juillet, 15 décembre, 5 janvier, 6 janvier | Haute saison fin d'annee : test sur mois/jour (pas l'année) |
| 6 | 18/12 | 2 | Week-end et prix d'une nuit (R6) | `1cc92b5` | Vanille jeudi 4 fév : 180 000 ; vendredi 5 fev : 216 000 ; vendredi 16 juil : 324 000 | Arrondi entier : `intdiv(base × saison × we + 5000, 10000)` |
| 7 | 18/12 | 2 | Sejour minimal (R7) | `75b0fd5` | Vanille 24→27 déc 2027 : refus (5 nuits) ; 14→16 juil 2027 : refus (3 nuits) ; 20→23 déc 2027 : accepte | Controle seulement si demande valide |


## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |`f49c98c` |
| 2 | `niveau-2` | |
| 3 | `niveau-3` | |
