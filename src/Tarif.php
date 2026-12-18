<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

/**
 * Règles R5, R6 et R7 : calcul du montant d'une réservation (Tâche T5).
 * Tous les calculs sont effectués en entiers (Ariary), sans flottants.
 */
final class Tarif
{
    /**
     * Calcule le montant final en Ariary selon l'ordre :
     * base -> majoration express (R5) -> remise grand groupe (R6) -> arrondi (R7).
     */
    public static function calculerMontant(
        int $prixCouvert,
        int $couvertsParJour,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        $dtDebut = new DateTimeImmutable($dateDebut);
        $dtFin = new DateTimeImmutable($dateFin);
        $dtJour = new DateTimeImmutable($dateJour);

        $nbJours = (int) $dtDebut->diff($dtFin)->format('%r%a') + 1;
        $repas = $couvertsParJour * $nbJours;

        // R5 : prix de base puis majoration express (+10 % si écart entre 2 et 4 jours)
        $montant = $repas * $prixCouvert;
        $ecart = (int) $dtJour->diff($dtDebut)->format('%r%a');
        if ($ecart >= 2 && $ecart <= 4) {
            $montant += intdiv($montant * 10, 100);
        }

        // R6 : remise grand groupe (-10 % si au moins 100 repas)
        if ($repas >= 100) {
            $montant -= intdiv($montant * 10, 100);
        }

        // R7 : arrondi à la centaine d'Ariary supérieure
        return self::arrondirCentaineSuperieure($montant);
    }

    /**
     * Récupère le prix du menu via une requête préparée puis calcule le montant.
     */
    public static function calculerMontantPourMenu(
        PDO $pdo,
        string $codeMenu,
        int $couvertsParJour,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $codeMenu]);
        $prixCouvert = $stmt->fetchColumn();

        if ($prixCouvert === false) {
            throw new InvalidArgumentException("Menu inconnu : $codeMenu");
        }

        return self::calculerMontant((int) $prixCouvert, $couvertsParJour, $dateDebut, $dateFin, $dateJour);
    }

    /**
     * Arrondit un entier positif ou nul à la centaine supérieure.
     * Exemples : 4950 -> 5000, 5000 -> 5000, 5001 -> 5100.
     */
    public static function arrondirCentaineSuperieure(int $montant): int
    {
        if ($montant <= 0) {
            return 0;
        }

        return intdiv($montant + 99, 100) * 100;
    }

    /**
     * Formate un montant en Ariary (ex. 467800 -> "467 800 Ar").
     */
    public static function formaterAriary(int $montant): string
    {
        return number_format($montant, 0, '', ' ') . ' Ar';
    }
}
