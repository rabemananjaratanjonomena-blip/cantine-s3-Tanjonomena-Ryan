# Journal de travail : ETU4678

> **Exemple fictif**, rempli pour montrer le niveau attendu. Les noms, les numéros et les hash sont inventés.

- **Nom et prénom** : Razafimbelo Ryan
- **Numéro d'étudiant** : ETU4678
- **Rôle dans le binôme** : B
- **Dépôt** : https://github.com/rabemananjaratanjonomena-blip/cantine-s3-Tanjonomena-Ryan.git
- **Binôme** : Rabemananjara Tanjonomena (ETU5045)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 14:28 | T3 : R3 et R4 (Délai de préparation et disponibilité) | 6f250f9 | N1-18 N1-19 N1-20 N1-21 N1-22 N1-23 N1-24 | Relu par Tanjonomena, il a vu que la règle 3 était plutôt courte |

## Difficultés rencontrées

- **Date du jour.** J'avais écrit `date('Y-m-d')` et mes cas du 2 mars donnaient des résultats faux le jour de la séance. Cause : l'horloge du serveur n'est pas la date des jeux d'essai. Solution : lire `date_jour` dans le formulaire.
- **Date inexistante.** `DateTime::createFromFormat` accepte `2026-02-30` et la transforme en 2 mars. Solution : reformater la date obtenue et la comparer au texte saisi.
- **Annulation d'une réservation commencée.** J'avais oublié le cas d'un écart négatif. Le cas N2-17 de Miora l'a révélé.

## Apprentissages

Un jeu d'essai de limite (le 30 février, l'écart négatif) trouve des erreurs qu'un cas « normal » ne montre jamais. J'ai aussi compris pourquoi on garde la ligne annulée : le montant d'origine et la date d'annulation restent disponibles.
