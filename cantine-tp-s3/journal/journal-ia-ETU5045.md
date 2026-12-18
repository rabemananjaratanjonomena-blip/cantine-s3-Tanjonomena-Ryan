# Journal IA : ETU5045

- **Nom et prénom** : Rabemananjara Tanjonomena
- **Numéro d'étudiant** : ETU5045

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Comment écrire la route `POST /reserver` et la règle R1 (nom, couverts, menu) | **Gardée.** Le code respecte l'énoncé et l'aide-mémoire. J'ai gardé `ctype_digit` car `is_numeric` accepterait `12,5`. | Tests N1-01 à N1-07 et N1-09 | a4777e8 |
| 2 | 2026-12-18 | Claude | Comment écrire la règle R2 (format des dates, date inexistante, fin avant début, 5 jours maximum) | **Modifiée.** Le bloc d'erreur était resté entre R1 et R2, donc R2 donnait une page blanche. Je l'ai déplacé après R2. Il y avait aussi un `}` en trop après `Flight::start();`, que j'ai supprimé. | Tests N1-10 à N1-14 : les erreurs R2 s'affichent après la correction | b8090d0 |
| 3 | 2026-12-18 | Claude | Comment brancher les fonctions de Ryan (R3 et R4) dans la route | **Modifiée.** Même erreur : R3 et R4 étaient après le bloc d'erreur. Je les ai mises avant. J'ai aussi ajouté le `require` du fichier de Ryan et supprimé le `use src\regles_b;` inutile. | <tests N1-15 à N1-24 à noter après T4> | a43cbca |
| 4 | 2026-12-18 | Claude | Comment enregistrer la réservation avec un montant de 0 (T1) | **Gardée.** Requête préparée, `date_reservation` prise dans le formulaire. | <tests N1-09, N1-14, N1-17, N1-18 : nouvelle ligne dans le tableau> | cc38f98 |
| 5 | 2026-12-18 | Claude | Réponses aux questions du niveau 1 et décisions pour `NOTES.md` | **Modifiée.** J'ai demandé des phrases plus courtes et plus simples. | <relu avec Ryan> | <hash du commit de NOTES.md> |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le bloc d'erreur placé avant la fin des règles. La page restait blanche au lieu d'afficher le message R2, puis le message R3 ou R4.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : <à écrire avec tes mots>