<?php
declare(strict_types=1);

namespace Bungalows;

final class Tarification
{
    /** Coefficient de saison d'une nuit (R5) : 150, 120 ou 100. */
    public static function saison(string $nuit): int
    {
        $mois = (int) substr($nuit, 5, 2);
        $jour = (int) substr($nuit, 8, 2);

        // Haute : 15/07 → 15/09
        if (($mois === 7 && $jour >= 15) || $mois === 8 || ($mois === 9 && $jour <= 15)) {
            return 150;
        }
        // Haute : 15/12 → 05/01
        if (($mois === 12 && $jour >= 15) || $mois === 1 && $jour <= 5) {
            return 150;
        }
        // Moyenne : 01/05 → 14/07
        if ($mois === 5 || $mois === 6 || ($mois === 7 && $jour <= 14)) {
            return 120;
        }
        // Moyenne : 16/09 → 30/11
        if (($mois === 9 && $jour >= 16) || $mois === 10 || $mois === 11) {
            return 120;
        }
        // Basse : reste
        return 100;
    }

     /** Coefficient week-end (R6) */
    public static function weekEnd(string $nuit): int
    {
        $d = Dates::lire($nuit);
        $jour = (int) $d->format('N'); // 1=lundi ... 7=dimanche
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }

    /** Prix d'une nuit (R6) : */
    public static function prixNuit(int $base, string $nuit): int
    {
        $saison = self::saison($nuit);
        $we = self::weekEnd($nuit);
        return intdiv($base * $saison * $we + 5000, 10000);
    }
}
