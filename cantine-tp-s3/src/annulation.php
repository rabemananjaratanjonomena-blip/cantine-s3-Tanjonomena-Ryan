<?php

function ecartJours(string $dateJour, string $dateDebut): int
{
    $diff = (new DateTimeImmutable($dateJour))->diff(new DateTimeImmutable($dateDebut));

    return (int) $diff->format('%r%a');
}

/**
 * R8 : pourcentage remboursé selon l'écart, ou null si l'annulation est refusée.
 */
function pourcentageRemboursement(int $ecart): ?int
{
    if ($ecart >= 7) {
        return 100;
    }
    if ($ecart >= 3) {
        return 50;
    }
    if ($ecart >= 0) {
        return 0;
    }

    return null;
}

function annulerReservation(PDO $pdo, int $id, string $dateJour): array
{
    $dateValide = DateTimeImmutable::createFromFormat('!Y-m-d', $dateJour);
    if ($dateValide === false || $dateValide->format('Y-m-d') !== $dateJour) {
        return [false, "R8 : la date du jour doit être au format AAAA-MM-JJ."];
    }

    $requete = $pdo->prepare('SELECT * FROM reservations WHERE id = ?');
    $requete->execute([$id]);
    $reservation = $requete->fetch();

    if ($reservation === false) {
        return [false, "R8 : la réservation n° $id n'existe pas."];
    }

    if ($reservation['statut'] === 'annulee') {
        return [false, "R8 : la réservation n° $id est déjà annulée."];
    }

    $pourcentage = pourcentageRemboursement(ecartJours($dateJour, $reservation['date_debut']));
    if ($pourcentage === null) {
        return [false, "R8 : la réservation n° $id a déjà commencé, elle ne peut plus être annulée."];
    }

    // Division entière : jamais de nombre à virgule pour l'argent.
    $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

    $maj = $pdo->prepare(
        "UPDATE reservations
         SET statut = 'annulee', date_annulation = ?, remboursement = ?
         WHERE id = ?"
    );
    $maj->execute([$dateJour, $remboursement, $id]);

    return [true, "Réservation n° $id annulée. Remboursement : $remboursement Ar ($pourcentage %)."];
}