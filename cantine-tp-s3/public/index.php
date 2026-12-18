<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../src/regles_b.php';
require_once __DIR__ . '/../src/annulation.php';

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

    $clientNettoye = trim($client);

    $longueur = mb_strlen($clientNettoye);

    if ($longueur < 1 || $longueur > 40) {
        $message = "R1 : le nom du client doit faire entre 1 et 40 caractères.";
    }

    if ($message === null) {
        if (!ctype_digit($couverts) || (int) $couverts < 1 || (int) $couverts > 50) {
            $message = "R1 : les couverts par jour doivent être un entier entre 1 et 50.";
        }
    }

    if ($message === null) {
        $requete = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = ?');
        $requete->execute([$menu]);
        if ((int) $requete->fetchColumn() === 0) {
            $message = "R1 : ce menu n'existe pas.";
        }
    }

    $debut = null;
    $fin = null;

    if ($message === null) {
        $debut = DateTime::createFromFormat('!Y-m-d', $dateDebut);
        $fin = DateTime::createFromFormat('!Y-m-d', $dateFin);

        $debutValide = $debut !== false && $debut->format('Y-m-d') === $dateDebut;
        $finValide = $fin !== false && $fin->format('Y-m-d') === $dateFin;

        if (!$debutValide || !$finValide) {
            $message = "R2 : les dates doivent être au format AAAA-MM-JJ et exister.";
        }
    }

    if ($message === null) {
        if ($fin < $debut) {
            $message = "R2 : la date de fin ne peut pas être avant la date de début.";
        }
    }

    if ($message === null) {
        $nbJours = (int) $debut->diff($fin)->format('%a') + 1;

        if ($nbJours > 5) {
            $message = "R2 : la réservation ne peut pas durer plus de 5 jours.";
        }
    }

       if ($message === null) {
        if (!delaiRespecte($dateDebut, $dateJour)) {
            $message = "R3 : le premier jour doit être au moins 2 jours après la date du jour.";
        }
    }

    if ($message === null) {
        if (!disponible($pdo, $dateDebut, $dateFin, (int) $couverts)) {
            $message = "R4 : il n'y a pas assez de places pour toute la période demandée.";
        }
    }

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

    $nbJours = (int) $debut->diff($fin)->format('%a') + 1;

    $montant = montantApresMajoration($pdo, $menu, (int) $couverts, $nbJours, $dateJour, $dateDebut);

    $requete = $pdo->prepare(
        'INSERT INTO reservations
            (client, menu, couverts, date_debut, date_fin, montant, statut, date_reservation)
         VALUES
            (:client, :menu, :couverts, :date_debut, :date_fin, :montant, :statut, :date_reservation)'
    );

    $requete->execute([
        ':client' => $clientNettoye,        
        ':menu' => $menu,
        ':couverts' => (int) $couverts,     
        ':date_debut' => $dateDebut,
        ':date_fin' => $dateFin,
        ':montant' => $montant,                    
        ':statut' => 'confirmee',
        ':date_reservation' => $dateJour,   
    ]);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => 'Réservation enregistrée. Montant : ' . $montant . ' Ar.',
        'type' => 'succes',
        'saisie' => [],                     
        'dateJour' => $dateJour,
    ]);

});

Flight::route('POST /annuler/@id', function ($id) {
    $pdo = Database::connexion();
    $dateJour = (string) Flight::request()->data->date_jour;

    [$ok, $message] = annulerReservation($pdo, (int) $id, $dateJour);

    Flight::render('accueil', [
        'reservations' => $pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus' => $pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message' => $message,
        'type' => $ok ? 'succes' : 'erreur',
        'saisie' => [],
        'dateJour' => $dateJour,
    ]);
});


Flight::start();