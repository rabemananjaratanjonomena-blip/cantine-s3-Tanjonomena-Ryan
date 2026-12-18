# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A |Rabemananjara Tanjonomena | ETU5045 |rabemananjaratanjonomena-blip |
| Étudiant B |  Razafimbelo Ryan| ETU4678| Jypoi921|

Adresse du dépôt public : 
https://github.com/rabemananjaratanjonomena-blip/cantine-s3-Tanjonomena-Ryan.git
---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

## Nos décisions

- R1 et R2 sont dans la route `POST /reserver` de `public/index.php`.
- R3 et R4 sont des fonctions dans `src/regles_b.php`. La route les appelle.
- R5, R6 et R7 sont dans `src/regles_prix.php`, dans une fonction à part.
- R8 est dans la route `POST /annuler/@id`.
- Un fichier par tâche pour éviter les conflits Git.
- Un seul bloc d'erreur, placé après toutes les règles.
- La date du jour vient du formulaire, jamais de l'horloge.
- L'argent reste en entiers, avec `intdiv`.

## Réponses aux questions de réflexion

### Niveau 1

1. Le navigateur peut être contourné. On peut changer la page ou envoyer une requête sans passer par lui. Les champs sont aussi en texte libre pour tester des valeurs fausses. Donc on vérifie tout en PHP.(recherches internet)
2. Elle est dans la fonction `couvertsReservesCeJour()` dans R4  , avec la condition statut = 'confirmee'. Si on l'oublie, les réservations annulées comptent quand même. Mme Hanta aurait des refus  alors qu'il reste de la place. Par exemple N1-22 serait refusé.

3. On vérifie dans le même ordre pour avoir toujours le même message. R3 et R4 ont besoin de dates correctes, donc R2 passe avant. Exemple : 0 couvert et la date 10/04/2026 cassent R1 et R2. Seul R1 s'affiche, car il est vérifié en premier.(aides IA)

### Niveau 2

1. Les nombres à virgule ne sont pas exacts en machine. En PHP, `0.1 + 0.2 == 0.3` donne faux, car le résultat est `0.30000000000000004`. Avec des entiers en Ariary, le calcul est toujours juste.(aides IA)
2. On garde la ligne pour garder l'historique. Avec une suppression, on perdrait le montant d'origine et la date d'annulation.(aides IA)
3. Avec une date en paramètre, le résultat est le même tous les jours. On peut aussi tester des cas limites sans changer l'horloge du serveur.(aides IA et vérification internet + camarades)