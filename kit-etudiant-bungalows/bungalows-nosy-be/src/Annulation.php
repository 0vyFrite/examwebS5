<?php
declare(strict_types=1);

namespace Bungalows;

final class Annulation
{
    public static function pourcentage(int $joursAvant, bool $hauteSaison = false): int
    {
        $facteur = $hauteSaison ? 2 : 1; // R14 : seuils doublés
        if ($joursAvant >= 14 * $facteur) {
            return 0;
        }
        if ($joursAvant >= 7 * $facteur) {
            return 30;
        }
        if ($joursAvant >= 2 * $facteur) {
            return 70;
        }
        return 100; // dernier palier, ou nombre négatif (arrivée dépassée)
    }

    /**
     * Calcule l'annulation d'une réservation.
     *
     * @param int    $net            net de la réservation (hors taxe)
     * @param int    $verse          somme déjà versée (l'acompte)
     * @param string $arrivee        date d'arrivée AAAA-MM-JJ
     * @param string $jourAnnulation date d'annulation AAAA-MM-JJ (paramètre, jamais lue ici)
     * @return array{jours:int, haute_saison:bool, pourcentage:int, penalite:int, remboursement:int, reste_du:int}
     */
    public static function calculer(int $net, int $verse, string $arrivee, string $jourAnnulation): array
    {
        $jours = Dates::ecartJours($jourAnnulation, $arrivee);
        // R14 : seule la nuit d'arrivée compte, pas le reste du séjour
        $hauteSaison = Saisons::estHaute($arrivee);
        $pourcentage = self::pourcentage($jours, $hauteSaison);
        // Pénalité arrondie à l'ariary le plus proche (0,5 vers le haut) : moitié du diviseur = 50
        $penalite = intdiv($net * $pourcentage + 50, 100);
        return [
            'jours' => $jours,
            'haute_saison' => $hauteSaison,
            'pourcentage' => $pourcentage,
            'penalite' => $penalite,
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}