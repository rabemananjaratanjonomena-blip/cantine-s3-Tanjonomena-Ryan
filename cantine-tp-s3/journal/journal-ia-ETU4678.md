# Journal IA : ETU4678

> **Exemple fictif.** Chaque usage est déclaré, vérifié, et la décision est justifiée.

- **Nom et prénom** : Razafimbelo Ryan
- **Numéro d'étudiant** : ETU4678

## Usages de l'IA

| N°  | Date             | Outil  | Demande (résumé)                                                                                                                 | Réponse : gardée, modifiée ou rejetée (pourquoi)                                                                                                                                                                       | Vérification faite                                                                                                         | Hash du commit |
| --- | ---------------- | ------ | -------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------- |
| 1   | 2026-12-18 14:28 | Claude | donne moi des données de teste sans touche au dossier                                                                            | **Gardée.** Ouvre un deuxième terminal Ton premier terminal fait tourner composer start, donc ne le ferme pas. Ouvre-en un autre (dans VS Code : le bouton + du panneau Terminal). Place-toi dans le dossier du projet | Mon test est bien lancé, mais PHP ne trouve pas le fichier src/regles_b.php : il n'existe pas encore dans le dossier src/. | 6f250f9        |
| 2   | 2026-12-18 14:28 | Gemini | Comment marche la fonction modify dans `<br>$limite = (new DateTimeImmutable($dateDuJour))->modify('+2 days')->format('Y-m-d');` | **Gardée.** puisque DateTimeImmutable est immuable (ne change pas) et qui retourne une nouvelle date, modify('+2 days') ajoute deux jours a la date que la fonction va retourner                                       |                                                                                                                            | 6f250f9        |
| 3   | 2026-12-21 15:12 | Gemin  | pourquoi lorsque l'ecart est a 10 c'est remboursee a 100 alors que si l'ecart est de 3 ce n'est que de 50                        | **Gardée.** la réponse parlé du cote juridiaue en general.                                                                                                                                                             |                                                                                                                            | 28b5712        |

## Bilan personnel

- Claude est mieux pour m'aider dans les taches complexes malgre le manque de token que j'ai.
- En regardant le code de plus pret, il semble plus facile a faire malgre certaine fonction et redaction qui me sont inconue.
