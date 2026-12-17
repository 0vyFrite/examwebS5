<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Remise
{
    public static function getRemise(
        PDO $db, 
        string $arrivee, 
        string $depart
    ): int {
        $nbNuits = Dates::ecartJours($arrivee, $depart);

        $stmt = $db->prepare(
            "SELECT valeur FROM remise WHERE nuits <= :n ORDER BY nuits DESC LIMIT 1"
        );
        $stmt->execute([':n' => $nbNuits]);
        $v = $stmt->fetchColumn();

        return $v === false ? 0 : (int) $v;
    }
}