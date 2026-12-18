<?php
namespace Bungalows;

/**
 * Prix des nuits (niveau 2).
 * R6 : prix d'une nuit = base × saison% × week-end% / 10 000, arrondi à l'ariary
 * le plus proche (0,5 vers le haut). Tout en entiers : aucun nombre à virgule.
 */
final class Tarif
{
    /** Majoration des nuits du vendredi et du samedi (en %). */
    public const WEEKEND = 120;
    public const SEMAINE = 100;

    /** Vrai si la nuit tombe un vendredi ou un samedi. */
    public static function estWeekend(string $nuit): bool
    {
        $jourSemaine = (int) Dates::lire($nuit)->format('N'); // 1 = lundi ... 7 = dimanche
        return $jourSemaine === 5 || $jourSemaine === 6;
    }

    /** R6 : prix d'une nuit, en ariary (entier). */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $saison = Saisons::coefficient($nuit);
        $weekend = self::estWeekend($nuit) ? self::WEEKEND : self::SEMAINE;
        // Arrondi à l'entier le plus proche : intdiv(valeur + moitié du diviseur, diviseur)
        return intdiv($prixBase * $saison * $weekend + 5000, 10000);
    }

    /**
     * Détail nuit par nuit d'un séjour : liste de paires [nuit, prix],
     * le format attendu par la page (variable « detail »).
     */
    public static function detail(int $prixBase, string $arrivee, string $depart): array
    {
        $detail = [];
        foreach (Dates::nuits($arrivee, $depart) as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }
}