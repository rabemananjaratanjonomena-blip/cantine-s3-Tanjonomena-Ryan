# Journal de travail : ETU4678

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Razafimbelo Ryan
- **Numéro d'étudiant** : ETU4678
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rabemananjaratanjonomena-blip/cantine-s3-Tanjonomena-Ryan.git
- **Binôme** : Rabemananjara Tanjonomena (ETU5045)

## Journal des tâches

| Date                | Tâche                                                 | Hash du commit | Jeux d'essai vérifiés (numéros)                             | Relecture croisée (qui a relu, remarque)                                                                                                                                                                                                                                                                                        |
| ------------------- | ----------------------------------------------------- | -------------- | ----------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 2026-12-18 14:28    | T3 : R3 et R4 (Délai de préparation et disponibilité) | 6f250f9        | N1-18 N1-19 N1-20 N1-21 N1-22 N1-23 N1-24                   | Relu par Tanjonomena, il a vu que la règle 3 était plutôt courte                                                                                                                                                                                                                                                                |
| 2026-12-18<br>16:19 | T6 : Route `POST /annuler/@id` et règle R8            | 28b5712        | N2-10 N2-11 N2-12 N2-13 N2-14 N2-15 N2-16 N2-17 N2-18 N2-19 | Relu par Tanjonomena, il a vu que les fonctions sont claires, typées et bien protégées (`intdiv()`, requêtes préparées, validation stricte de `Y-m-d`), mais `annulerReservation()` manque d'une transaction SQL avec verrou (`FOR UPDATE`) et `ecartJours()` reste une dépendance externe à sécuriser sur les écarts négatifs. |

## Difficultés rencontrées

- `composer install` **échouait** : l'extension PHP `zip` était désactivée dans `php.ini`. J'ai enlevé le `;` devant `extension=zip`.
- `git pull` **et** `git push` **bloqués** : j'avais une modification non commitée de `AIDE-GIT.md`, et mon binôme avait poussé avant moi. J'ai fait `git restore`, un commit, puis `git pull` et `git push`.
- **Éditeur de fusion ouvert** : Git créait un commit de fusion. J'ai enregistré et fermé l'éditeur sans changer le message.

## Apprentissages
