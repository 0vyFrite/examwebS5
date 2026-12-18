<?php
declare(strict_types=1);

namespace Bungalows;

/**
 * Contrôle d'une demande de séjour (niveau 1 : R1, R3, R4).
 * Aucune lecture de la date du jour ici : elle est toujours passée en paramètre.
 */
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
    public function get ()
    {

    }

    /**
     * Contrôle complet de la demande. Retourne la liste des refus.
     * Procédure (section 2.4) : un refus sur les dates s'affiche seul ;
     * sinon durée, adulte et capacité s'affichent ensemble.
     *
     * @param array $demande   champs du formulaire (voir demande() dans public/index.php)
     * @param ?array $bungalow ligne de la table bungalow, ou null si le numéro n'existe pas
     */
    public static function controler(array $demande, ?array $bungalow, string $jour): array
    {
        if ($bungalow === null) {
            return ['Ce bungalow n\'existe pas.'];
        }
        $erreurs = self::dates($demande['arrivee'], $demande['depart'], $jour);
        if ($erreurs !== []) {
            return $erreurs;
        }
        // Tâche suivante : durée et adulte (R4).
        return self::capacite($demande['adultes'], $demande['enfants'], (int) $bungalow['capacite']);
    }
}