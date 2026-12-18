<?php

declare(strict_types=1);

function calculerMontant(
    PDO $pdo,
    string $menu,
    int $couverts,
    int $nbJours,
    string $dateJour,
    string $dateDebut
): int {
    $requete = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
    $requete->execute([':code' => $menu]);
    $prix = (int) $requete->fetchColumn();

    $repas = $couverts * $nbJours;

    $base = $repas * $prix;

    $ecart = (int) (new DateTime($dateJour))->diff(new DateTime($dateDebut))->format('%a');

    if ($ecart >= 2 && $ecart <= 4) {
        $base = $base + intdiv($base * 10, 100);
    }

    if ($repas >= 100) {
        $base = $base - intdiv($base * 10, 100);
    }

    $base = intdiv($base + 99, 100) * 100;
    return $base;
}