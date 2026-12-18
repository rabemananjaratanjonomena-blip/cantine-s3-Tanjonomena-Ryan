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
| 2026-12-18 14:20 | T2 : R1 (nom, couverts, menu)  | a4777e8 | N1-1 à N1-7 et N1-9 | <à remplir après la relecture de Ryan> |
| 2026-12-18 14:38 | T2 : R2 (dates, durée) | b8090d0 |  N1-10 à N1-14| |
| 2026-12-18 15:05 | T3 : branchement de R3 et R4 dans la route | a43cbca |  N1-15 à N1-24| |
| 2026-12-18 15:15 | T1 : enregistrement de la réservation avec montant 0 | cc38f98 |  N1-09 , N1-17 , N1-22 | |
|2026-12-18 16:05 |T5 : R5 prix de base et majoration express|ebbc240|N2-01 à N2-04|---|
|2026-12-18 16:16 |T5 : R6 remise grand groupe|0e1357f|N2-01 à N2-04|---|

## Difficultés rencontrées

- **Page blanche.** J'avais mis le bloc d'erreur avant R2, puis avant R3 et R4. Quand une règle refusait, rien ne s'affichait. Solution : mettre un seul bloc d'erreur après toutes les règles.
- **Erreur de syntaxe.** Il y avait un `}` en trop après `Flight::start();`. La page ne marchait plus du tout. Je l'ai supprimé.
- **Serveur arrêté.** Le navigateur affichait `ERR_CONNECTION_REFUSED`. Le serveur PHP n'était pas lancé. Solution : lancer `composer start` et laisser le terminal ouvert.
- **Fonctions de Ryan non utilisées.** R3 et R4 ne marchaient pas. Il fallait charger son fichier avec `require` et appeler les fonctions dans la route.

## Apprentissages

- Les règles doivent être vérifiées dans l'ordre. Le premier refus s'affiche seul.
- Le navigateur ne suffit pas pour contrôler les saisies. Il faut tout vérifier en PHP.
- Pour `2026-02-30`, PHP corrige la date en 2 mars. Il faut reformater la date et la comparer avec le texte tapé.
- On utilise `ctype_digit` parce que `is_numeric` accepte `12.5`.
- Un jeu d'essai de limite trouve des erreurs qu'un cas normal ne montre pas.
