# Journal de travail : ETU5045

- **Nom et prénom** : Rabemananjara Tanjonomena
- **Numéro d'étudiant** : ETU5045
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/rabemananjaratanjonomena-blip/cantine-s3-Tanjonomena-Ryan.git
- **Binôme** : Razafimbelo Ryan (ETU4678)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Dépôt public créé, premier commit « Projet de départ » | 4ac55c5 | Page d'accueil affichée | Tanjona a cloné et ryan a pull |
| 2026-12-18 14:20 | T2 : R1 (nom, couverts, menu) | a4777e8 | N1-1 à N1-7 et N1-9 | Ryan : vérification du nom, des couverts et du menu |
| 2026-12-18 14:38 | T2 : R2 (dates, durée) | b8090d0 | N1-10 à N1-14 | Ryan : vérification des dates et de la durée |
| 2026-12-18 15:05 | T3 : branchement de R3 et R4 dans la route | a43cbca | N1-15 à N1-24 | Ryan : vérification du branchement des règles R3 et R4 |
| 2026-12-18 15:15 | T1 : enregistrement de la réservation avec montant 0 | cc38f98 | N1-09, N1-17, N1-22 | Ryan : vérification de l'enregistrement avec montant 0 |
| 2026-12-18 16:05 | T5 : R5 prix de base et majoration express | ebbc240 | N2-01 à N2-04 | Ryan : vérification du prix de base et de la majoration express |
| 2026-12-18 16:16 | T5 : R6 remise grand groupe | 0e1357f | N2-06 à N2-07 | Ryan : vérification de la remise grand groupe |
| 2026-12-18 16:25 | T5 : R7 arrondi à la centaine supérieure | 0cc6d3b | N2-01 à N2-09 | Ryan : vérification de l'arrondi à la centaine supérieure |


## Difficultés rencontrées

- **Page blanche.** J'avais mis le bloc d'erreur avant R2, puis avant R3 et R4. Quand une règle refusait, rien ne s'affichait. Solution : mettre un seul bloc d'erreur après toutes les règles.
- **Erreur de syntaxe.** Il y avait un `}` en trop après `Flight::start();`. La page ne marchait plus du tout. Je l'ai supprimé.
- **Serveur arrêté.** Le navigateur affichait `ERR_CONNECTION_REFUSED`. Le serveur PHP n'était pas lancé. Solution : lancer `composer start` et laisser le terminal ouvert.
- **Fonctions de Ryan non utilisées.** R3 et R4 ne marchaient pas. Il fallait charger son fichier avec `require` et appeler les fonctions dans la route.
- **Git en HEAD détachée.** Le `git push` était refusé à cause d'un rebase en cours. J'ai terminé le rebase avec `git rebase --continue`, puis j'ai poussé.
- **Mauvais montant au test N2-02.** J'ai obtenu 60 000 Ar au lieu de 90 000 Ar. Le menu choisi dans la liste n'était pas le zébu. Solution : choisir le bon menu avant de cliquer sur Réserver.

## Apprentissages

- Les règles doivent être vérifiées dans l'ordre. Le premier refus s'affiche seul.
- Le navigateur ne suffit pas pour contrôler les saisies. Il faut tout vérifier en PHP.
- Pour `2026-02-30`, PHP corrige la date en 2 mars. Il faut reformater la date et la comparer avec le texte tapé.
- On utilise `ctype_digit` parce que `is_numeric` accepte `12.5`.
- Un jeu d'essai de limite trouve des erreurs qu'un cas normal ne montre pas.
- Le calcul du prix suit un ordre précis : base, majoration, remise, puis arrondi. Si on change l'ordre, le montant change.
- L'argent reste en entiers. On utilise `intdiv` pour les pourcentages, et pas `round()`.
- L'arrondi à la centaine supérieure se fait avec `intdiv($montant + 99, 100) * 100`. Je l'ai vérifié sur 4 950, 5 000 et 5 001.