<?php
namespace Bungalows;

use PDO;

final class Validation
{
    /**
     * R1 : retourne la liste des refus sur les dates (liste vide si tout est correct).
     */
    public static function dates(string $arrivee, string $depart, string $jour): array
    {
        if (Dates::lire($jour) === null) {
            return ['La date du jour est invalide (format AAAA-MM-JJ attendu).'];
        }
        $erreurs = [];
        if (Dates::lire($arrivee) === null) {
            $erreurs[] = "La date d'arrivée est invalide (format AAAA-MM-JJ, date réelle attendue).";
        }
        if (Dates::lire($depart) === null) {
            $erreurs[] = 'La date de départ est invalide (format AAAA-MM-JJ, date réelle attendue).';
        }
        if ($erreurs !== []) {
            return $erreurs;
        }
        if ($arrivee < $jour) {
            $erreurs[] = "L'arrivée est dans le passé.";
        }
        if ($depart <= $arrivee) {
            $erreurs[] = "Le départ doit être strictement après l'arrivée.";
        }
        return $erreurs;
    }

    
    //  R4 : un séjour dure 30 nuits au plus.
    
    public static function duree(string $arrivee, string $depart): array
    {
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits > 30) {
            return ["Le séjour dure $nuits nuits : 30 nuits au plus."];
        }
        return [];
    }

    /** R4 : il faut au moins un adulte. */
    public static function adulte(int $adultes): array
    {
        if ($adultes < 1) {
            return ['Il faut au moins un adulte.'];
        }
        return [];
    }

    /**
     * R3 : retourne la liste des refus sur la capacité.
     * Places occupées = adultes + enfants/2 (arrondi à l'entier supérieur,
     * calculé avec des entiers : intdiv(enfants + 1, 2)).
     */
    public static function capacite(int $adultes, int $enfants, int $capacite): array
    {
        if ($enfants < 0) {
            return ["Le nombre d'enfants ne peut pas être négatif."];
        }
        $places = $adultes + intdiv($enfants + 1, 2);
        if ($places > $capacite) {
            return ["Capacité dépassée : $places places nécessaires pour un bungalow de $capacite places."];
        }
        return [];
    }

    public static function reservation(PDO $db, string $arrivee, string $depart, int $idBungalow): array
    {
        $libre = Disponibilite::estLibre($db, (int) $idBungalow, $arrivee, $depart);
        if (!$libre) return ["Ce bungalow est réservé"];
        return [];
    }

    public static function remises(
        PDO $db,
        string $arrivee,
        string $depart,
        string $email
    ): array {
        $choix = Remise::getRemises($db, $arrivee, $depart, $email);

        if ($choix['pct'] === 0) {
            return [];
        }

        $nbNuits = Dates::ecartJours($arrivee, $depart);
        $nbSejours = Remise::getSejoursPourClient($db, $email, $arrivee);

        if ($choix['type'] === 'longue durée') {
            return ["$nbNuits nuits : remise de {$choix['pct']}%"];
        }
        return ["$nbSejours séjours : remise de {$choix['pct']}%"];
    }

    public static function nuitsMinimum(string $arrivee, string $depart): int
    {
        $minimum = 1;
        foreach(Dates::nuits($arrivee, $depart) as $nuit)
        {
             $md = substr($nuit, 5); // « MM-JJ »
            if ($md >= '12-24' || $md <= '01-01') {
                return 5; // le plus fort : inutile de regarder les autres nuits
            }
            if (Saisons::estHaute($nuit)) {
                $minimum = 3;
            }
        }
        return $minimum;
    }
    /** R7 : retourne la liste des refus sur le séjour minimal. */
    public static function sejourMinimal(string $arrivee, string $depart): array
    {
        $minimum = self::nuitsMinimum($arrivee, $depart);
        $nuits = Dates::ecartJours($arrivee, $depart);
        if ($nuits < $minimum) {
            return ["Séjour minimal : $minimum nuits sur cette période ($nuits demandées)."];
        }
        return [];
    }


    /**
     * @param array $demande   champs du formulaire (voir demande() dans public/index.php)
     * @param ?array $bungalow ligne de la table bungalow, ou null si le numéro n'existe pas
     */
    public static function controler(PDO $db, array $demande, ?array $bungalow, string $jour): array
    {
        if ($bungalow === null) {
            return ["Ce bungalow n'existe pas."];
        }

        $erreurs = self::dates($demande['arrivee'], $demande['depart'], $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }

        // R3, R4 : durée, adulte, capacité — cumulables entre eux
        $erreurs = array_merge(
            self::duree($demande['arrivee'], $demande['depart']),
            self::adulte($demande['adultes']),
            self::capacite($demande['adultes'], $demande['enfants'], (int) $bungalow['capacite'])
        );
        if ($erreurs !== []) {
            return $erreurs;
        }

        // R2 : disponibilité — seulement si la demande est valide (procédure §2.4)
        return self::reservation($db, $demande['arrivee'], $demande['depart'], (int) $bungalow['id']);
    }
}