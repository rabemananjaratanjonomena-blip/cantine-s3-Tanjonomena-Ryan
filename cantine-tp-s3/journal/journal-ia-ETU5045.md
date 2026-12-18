# Journal IA : ETU5045

- **Nom et prénom** : Rabemananjara Tanjonomena
- **Numéro d'étudiant** : ETU5045

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude | Comment écrire la route `POST /reserver` et la règle R1 (nom, couverts, menu) | **Gardée.** Le code respecte l'énoncé et l'aide-mémoire. J'ai gardé `ctype_digit` car `is_numeric` accepterait `12,5`. | Tests N1-01 à N1-07 et N1-09 | a4777e8 |
| 2 | 2026-12-18 | Claude | Comment écrire la règle R2 (format des dates, date inexistante, fin avant début, 5 jours maximum) | **Modifiée.** Le bloc d'erreur était resté entre R1 et R2, donc R2 donnait une page blanche. Je l'ai déplacé après R2. Il y avait aussi un `}` en trop après `Flight::start();`, que j'ai supprimé. | Tests N1-10 à N1-14 : les erreurs R2 s'affichent après la correction | b8090d0 |
| 3 | 2026-12-18 | Claude | Comment brancher les fonctions de Ryan (R3 et R4) dans la route | **Modifiée.** Même erreur : R3 et R4 étaient après le bloc d'erreur. Je les ai mises avant. J'ai aussi ajouté le `require` du fichier de Ryan et supprimé le `use src\regles_b;` inutile. | Tests N1-15 à N1-24 | a43cbca |
| 4 | 2026-12-18 | Claude | Comment enregistrer la réservation avec un montant de 0 (T1) | **Gardée.** Requête préparée, `date_reservation` prise dans le formulaire. | Tests N1-09, N1-17, N1-22 : la nouvelle ligne apparaît dans le tableau | cc38f98 |
| 5 | 2026-12-18 | Claude | R5 : prix de base et majoration express de 10 % | **Gardée.** Fonction dans `src/regles_prix.php`, requête préparée, `intdiv` pour les 10 %. | N2-01 à N2-04. Au N2-02 j'ai eu 60 000 Ar au lieu de 90 000 Ar : le menu choisi dans la liste n'était pas le zébu. Corrigé en choisissant le bon menu. | ebbc240 |
| 6 | 2026-12-18 | Claude | R6 : remise de 10 % si repas ≥ 100 | **Gardée.** Placée après la majoration, comme l'impose l'ordre du sujet. | N2-06 et N2-07 | 0e1357f |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : le bloc d'erreur placé avant la fin des règles. La page restait blanche au lieu d'afficher le message R2, puis le message R3 ou R4.
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : Je sais expliquer pourquoi j'utilise ctype_digit et pas is_numeric. is_numeric accepte 12.5, alors que le sujet demande un entier. ctype_digit accepte seulement des chiffres, donc il refuse abc, 12,5 et -3. Je sais aussi expliquer l'arrondi à la centaine supérieure. J'ajoute 99, je divise par 100 avec intdiv, puis je multiplie par 100. Par exemple, 4 950 devient 5 049, puis 50, puis 5 000. Un montant déjà rond, comme 5 000, ne change pas.