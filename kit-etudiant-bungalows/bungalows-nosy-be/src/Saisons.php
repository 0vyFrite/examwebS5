<?php
namespace Bungalows;


//   R5 : saison d'une nuit, selon sa date (la date du soir, voir section 1.7).
//  Les bornes sont incluses. Les comparaisons portent sur « MM-JJ » (texte),donc l'année n'intervient pas.Coefficients en pourcentage (entiers) : 100, 120 ou 150.

final class Saisons
{
    public const BASSE = 100;
    public const MOYENNE = 120;
    public const HAUTE = 150;

    /** Coefficient de saison (en %) d'une nuit « AAAA-MM-JJ ». */
    public static function coefficient(string $nuit): int
    {
        $md = substr($nuit, 5); // « MM-JJ »

        // Haute : du 15 juillet au 15 septembre, et du 15 décembre au 5 janvier
        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }
        // Moyenne : du 1er mai au 14 juillet, et du 16 septembre au 30 novembre
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }
        // Basse : le reste (6 janvier au 30 avril, 1er au 14 décembre)
        return self::BASSE;
    }
    /** Vrai si la nuit est de haute saison (sert à R7, R9 et R14). */
    public static function estHaute(string $nuit): bool
    {
        return self::coefficient($nuit) === self::HAUTE;
    }
}