<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use PDO;

/**
 * Règles R3 (délai de préparation) et R4 (disponibilité journalière) — Tâche T3.
 */
final class Disponibilite
{
    public const CAPACITE_MAX = 120;
    public const DELAI_MIN_JOURS = 2;

    /**
     * R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
     * Retourne null si valide, sinon un message d'erreur commençant par « R3 : ».
     */
    public static function verifierDelai(string $dateJour, string $dateDebut): ?string
    {
        $dtJour = self::parserDate($dateJour);
        $dtDebut = self::parserDate($dateDebut);

        if ($dtJour === null || $dtDebut === null) {
            return 'R3 : date invalide pour le contrôle du délai de préparation.';
        }

        $ecart = (int) $dtJour->diff($dtDebut)->format('%r%a');
        if ($ecart < self::DELAI_MIN_JOURS) {
            return sprintf(
                'R3 : la réservation doit commencer au moins %d jours après la date du jour (%s).',
                self::DELAI_MIN_JOURS,
                $dateJour
            );
        }

        return null;
    }

    /**
     * Calcule la somme des couverts des réservations confirmées pour un jour donné.
     */
    public static function couvertsReservesPourJour(PDO $pdo, string $jour): int
    {
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour
               AND date_fin >= :jour"
        );
        $stmt->execute([':jour' => $jour]);

        return (int) $stmt->fetchColumn();
    }

    /**
     * R4 : pour chaque jour de la période, réservés + demandés <= 120.
     * Retourne null si disponible, sinon un message d'erreur commençant par « R4 : ».
     */
    public static function verifierDisponibilite(
        PDO $pdo,
        string $dateDebut,
        string $dateFin,
        int $couvertsDemandes
    ): ?string {
        $courant = self::parserDate($dateDebut);
        $fin = self::parserDate($dateFin);

        if ($courant === null || $fin === null || $courant > $fin) {
            return 'R4 : période invalide pour vérifier la disponibilité.';
        }

        while ($courant <= $fin) {
            $jourStr = $courant->format('Y-m-d');
            $dejaReserves = self::couvertsReservesPourJour($pdo, $jourStr);

            if ($dejaReserves + $couvertsDemandes > self::CAPACITE_MAX) {
                $restants = max(0, self::CAPACITE_MAX - $dejaReserves);
                return sprintf(
                    'R4 : capacité dépassée le %s (%d réservés + %d demandés > %d, %d places restantes).',
                    $jourStr,
                    $dejaReserves,
                    $couvertsDemandes,
                    self::CAPACITE_MAX,
                    $restants
                );
            }

            $courant = $courant->modify('+1 day');
        }

        return null;
    }

    /**
     * Applique R3 puis R4 dans l'ordre imposé par l'énoncé.
     */
    public static function verifierR3EtR4(
        PDO $pdo,
        string $dateJour,
        string $dateDebut,
        string $dateFin,
        int $couvertsDemandes
    ): ?string {
        return self::verifierDelai($dateJour, $dateDebut)
            ?? self::verifierDisponibilite($pdo, $dateDebut, $dateFin, $couvertsDemandes);
    }

    private static function parserDate(string $texte): ?DateTimeImmutable
    {
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $texte);
        if ($date === false || $date->format('Y-m-d') !== $texte) {
            return null;
        }

        return $date;
    }
}
