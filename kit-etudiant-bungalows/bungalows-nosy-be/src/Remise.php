<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    public static function getRemisePourNuitee(
        PDO $db, 
        string $arrivee, 
        string $depart
    ): int {
        $nbNuits = Dates::ecartJours($arrivee, $depart);

        $stmt = $db->prepare(
            "SELECT valeur FROM remiseNuitee WHERE nuits <= :n ORDER BY nuits DESC LIMIT 1"
        );
        $stmt->execute([':n' => $nbNuits]);
        $v = $stmt->fetchColumn();

        return $v === false ? 0 : (int) $v;
    }

    public static function getSejoursPourClient(PDO $db, string $email, string $jour): int
    {
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM reservation
            WHERE LOWER(TRIM(email)) = LOWER(TRIM(:email))
            AND statut = 'CONFIRMEE'
            AND depart <= :jour"
        );
        $stmt->execute([':email' => $email, ':jour' => $jour]);
        return (int) $stmt->fetchColumn();
    }

    public static function getRemisePourSejour(
        PDO $db,
        string $jour,
        string $email
    ): int {
        $sejours = self::getSejoursPourClient($db, $email, $jour);

        $stmt = $db->prepare(
            "SELECT valeur FROM remiseSejour
            WHERE sejours <= :n
            ORDER BY sejours DESC
            LIMIT 1"
        );
        $stmt->execute([':n' => $sejours]);
        $v = $stmt->fetchColumn();

        return $v === false ? 0 : (int) $v;
    }

    public static function getRemises(
        PDO $db,
        string $arrivee,
        string $depart,
        string $email
    ): array {
        // R8 : remise de longue durée
        $pctDuree = self::getRemisePourNuitee($db, $arrivee, $depart);

        // R9 : remise de fidélité — « jour » = date d'arrivée du client
        $pctFidelite = self::getRemisePourSejour($db, $arrivee, $email);

        // R10 : la plus forte ; égalité → longue durée
        if ($pctDuree >= $pctFidelite) {
            return ['pct' => $pctDuree, 'type' => $pctDuree > 0 ? 'longue durée' : 'aucune'];
        }
        return ['pct' => $pctFidelite, 'type' => 'fidélité'];
    }
}