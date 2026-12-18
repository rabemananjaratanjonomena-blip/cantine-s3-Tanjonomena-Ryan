<?php

/**
 * R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
 * Les deux dates sont au format AAAA-MM-JJ (déjà validées par R2).
 * Retourne true si le délai est respecté.
 */
function delaiRespecte(string $dateDebut, string $dateDuJour): bool
{
    // La date du jour vient du formulaire, jamais de l'horloge du serveur.
    $limite = (new DateTimeImmutable($dateDuJour))->modify('+2 days')->format('Y-m-d');

    // Le format AAAA-MM-JJ se compare correctement comme du texte.
    return $dateDebut >= $limite;
}

const CAPACITE_PAR_JOUR = 120;

/**
 * Nombre de couverts déjà réservés un jour donné
 * (réservations confirmées dont la période contient ce jour).
 * Les réservations annulées ne comptent pas.
 */
function couvertsReservesCeJour(PDO $pdo, string $jour): int
{
    $requete = $pdo->prepare(
        "SELECT COALESCE(SUM(couverts), 0)
         FROM reservations
         WHERE statut = 'confirmee'
           AND date_debut <= :jour_a
           AND date_fin >= :jour_b"
    );
    $requete->execute([':jour_a' => $jour, ':jour_b' => $jour]);

    return (int) $requete->fetchColumn();
}

/**
 * R4 : pour chaque jour de la période,
 * déjà réservé + demandé <= 120. Un seul jour en dépassement suffit pour refuser.
 */
function disponible(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): bool
{
    $jour = new DateTimeImmutable($dateDebut);
    $fin = new DateTimeImmutable($dateFin);

    while ($jour <= $fin) {
        $dejaReserves = couvertsReservesCeJour($pdo, $jour->format('Y-m-d'));
        if ($dejaReserves + $couverts > CAPACITE_PAR_JOUR) {
            return false;
        }
        $jour = $jour->modify('+1 day');
    }

    return true;
}