<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Acompte
{
    public static function montant(PDO $db, int $net, int $joursAvant): int
    {
        $stmt = $db->query("SELECT pourcentage, seuil_jours, arrondi FROM acompte ORDER BY id LIMIT 1");
        $a = $stmt->fetch();
        if ($a === false) {
            return $net;
        }

        $pct = (int) $a['pourcentage'];
        $seuil = (int) $a['seuil_jours'];
        $arrondi = (int) $a['arrondi'];

        if ($joursAvant < $seuil) {
            return $net;
        }

        $diviseur = $arrondi * 100;
        $acompte = intdiv($net * $pct + $diviseur - 1, $diviseur) * $arrondi;
        return min($acompte, $net);
    }
}