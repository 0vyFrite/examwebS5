<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Disponibilite
{
    public static function compterConflits(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): int {
        $query = "SELECT COUNT(*) FROM reservation
                    WHERE id_bungalow = :b
                      AND statut = 'CONFIRMEE'
                      AND arrivee < :depart
                      AND depart > :arrivee";
        $params = [':b' => $idBungalow, ':arrivee' => $arrivee, ':depart' => $depart];
        if ($ignorerReservation !== null) {
            $query .= " AND id <> :ignorer";
            $params[':ignorer'] = $ignorerReservation;
        }
        $stmt = $db->prepare($query);
        $stmt->execute($params);
        $nbRerervation = (int) $stmt->fetchColumn();

        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM fermeture
             WHERE id_bungalow = :b AND debut < :depart AND fin > :arrivee"
        );
        $stmt->execute([':b' => $idBungalow, ':arrivee' => $arrivee, ':depart' => $depart]);
        $nbFermeture = (int) $stmt->fetchColumn();

        return $nbRerervation + $nbFermeture;
    }

    public static function estLibre(
        PDO $db,
        int $idBungalow,
        string $arrivee,
        string $depart,
        ?int $ignorerReservation = null
    ): bool {
        return self::compterConflits($db, $idBungalow, $arrivee, $depart, $ignorerReservation) === 0;
    }
}