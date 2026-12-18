<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use App\Database;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function () {
    $pdo = Database::connexion();

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => null,        // texte affiché en haut de page
        'type' => 'succes',       // 'succes' ou 'erreur'
        'saisie' => [],           // valeurs à remettre dans le formulaire
        'dateJour' => '2026-03-02',
    ]);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
// Route appelée par le formulaire (method="post" action="/reserver").
Flight::route('POST /reserver', function () {
    $pdo = Database::connexion();

    // On les lit et on les remet dans $saisie pour réafficher le formulaire rempli.
    $donnees = Flight::request()->data;
    $client = (string) $donnees->client;
    $menu = (string) $donnees->menu;
    $couverts = (string) $donnees->couverts;
    $dateDebut = (string) $donnees->date_debut;
    $dateFin = (string) $donnees->date_fin;
    $dateJour = (string) $donnees->date_jour;

    $saisie = [
        'client' => $client,
        'menu' => $menu,
        'couverts' => $couverts,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
    ];

    $message = null;

    // ---------- R1 : saisies correctes ----------

    // trim() enlève les espaces au début et à la fin.
    // Sans ça, un nom fait de 3 espaces serait accepté (cas N1-02).
    $clientNettoye = trim($client);

    // mb_strlen() compte les caractères (et non les octets comme strlen),
    // donc un nom avec des accents (« Lycée ») est compté correctement.
    $longueur = mb_strlen($clientNettoye);

    if ($longueur < 1 || $longueur > 40) {
        $message = "R1 : le nom du client doit faire entre 1 et 40 caractères.";
    }

    // ctype_digit() vaut vrai seulement si la chaîne n'a que des chiffres.
    // Cela refuse « abc », « 12,5 », « -3 » et la chaîne vide.
    // On ne peut pas utiliser is_numeric() : il accepterait « 12.5 ».
    if ($message === null) {
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            $message = "R1 : les couverts par jour doivent être un entier entre 1 et 50.";
        }
    }

    // Requête préparée : le « ? » est remplacé par $menu de façon sûre.
    // On ne colle jamais une variable dans le texte SQL (injection SQL).
    if ($message === null) {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $requete->execute([$menu]);
        if ((int) $requete->fetchColumn() === 0) {
            $message = "R1 : ce menu n'existe pas.";
        }
    }

    // ---------- Si refus : on réaffiche la page avec l'erreur ----------
    if ($message !== null) {
        Flight::render('accueil', [
            'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
            'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
            'message' => $message,
            'type' => 'erreur',
            'saisie' => $saisie,
            'dateJour' => $dateJour,
        ]);
        return;
    }

    // Ici R2, R3, R4 seront ajoutées, puis l'enregistrement (T1).
});
Flight::start();
