<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Taxe
{
    public static function montant(PDO $db, int $adultes, int $nbNuits): int
    {
        $stmt = $db->query("SELECT montant, nuits FROM taxe ORDER BY id LIMIT 1");
        $t = $stmt->fetch();
        if ($t === false) {
            return 0;
        }
        return (int) $t['montant'] * $adultes * min($nbNuits, (int) $t['nuits']);
    }
}