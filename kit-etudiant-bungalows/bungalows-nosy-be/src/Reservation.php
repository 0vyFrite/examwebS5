<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;
use Throwable;

final class Reservation
{
    public static function reserver(PDO $db, array $demande, string $jour): array
    {
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$demande['id_bungalow']]);
        $bungalow = $stmt->fetch();
        if ($bungalow === false) {
            return ['ok' => false, 'message' => "Ce bungalow n'existe pas.", 'id' => null];
        }

        $db->exec('BEGIN IMMEDIATE');
        try {
            $erreurs = Validation::controler($db, $demande, $bungalow, $jour);
            if ($erreurs === []) {
                $erreurs = Validation::sejourMinimal($demande['arrivee'], $demande['depart']);
            }
            if ($erreurs !== []) {
                $db->exec('ROLLBACK');
                return ['ok' => false, 'message' => implode(' ', $erreurs), 'id' => null];
            }

            $nbNuits = Dates::ecartJours($demande['arrivee'], $demande['depart']);
            $detail = Tarif::detail((int) $bungalow['prix_base'], $demande['arrivee'], $demande['depart']);
            $sousTotal = 0;
            foreach ($detail as [, $prix]) {
                $sousTotal += $prix;
            }

            $choix = Remise::getRemises($db, $demande['arrivee'], $demande['depart'], $demande['email']);
            $remise = intdiv($sousTotal * $choix['pct'] + 50, 100);
            $net = $sousTotal - $remise;

            $taxe = Taxe::montant($db, $demande['adultes'], $nbNuits);
            $joursAvant = Dates::ecartJours($jour, $demande['arrivee']);
            $acompte = Acompte::montant($db, $net, $joursAvant);

            $stmt = $db->prepare(
                "INSERT INTO reservation
                 (id_bungalow, nom_client, email, arrivee, depart, adultes, enfants,
                  statut, net, taxe, verse, cree_le)
                 VALUES (:b, :nom, :email, :arrivee, :depart, :adultes, :enfants,
                         'CONFIRMEE', :net, :taxe, :verse, :cree)"
            );
            $stmt->execute([
                ':b' => $demande['id_bungalow'],
                ':nom' => $demande['nom_client'],
                ':email' => $demande['email'],
                ':arrivee' => $demande['arrivee'],
                ':depart' => $demande['depart'],
                ':adultes' => $demande['adultes'],
                ':enfants' => $demande['enfants'],
                ':net' => $net,
                ':taxe' => $taxe,
                ':verse' => $acompte,
                ':cree' => $jour,
            ]);
            $id = (int) $db->lastInsertId();

            $db->exec('COMMIT');
            return ['ok' => true, 'message' => "Réservation n°$id enregistrée.", 'id' => $id];
        } catch (Throwable $e) {
            // Toute exception → ROLLBACK (la transaction est fermée dans tous les cas)
            if ($db->inTransaction()) {
                $db->exec('ROLLBACK');
            }
            return ['ok' => false, 'message' => 'Erreur : ' . $e->getMessage(), 'id' => null];
        }
    }
}