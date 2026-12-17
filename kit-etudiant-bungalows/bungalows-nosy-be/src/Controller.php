<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

/**
 * Contrôleur des routes : devis, réservation, annulation.
 * Les routes dans public/index.php ne font qu'appeler ces méthodes.
 */
final class Controller
{
    /** Affiche la page d'accueil. */
    public static function accueil(): void
    {
        self::page();
    }

    /** POST /devis : validation + calcul du devis. */
    public static function devis(): void
    {
        $db = Base::ouvrir();
        $demande = self::demande();
        $jour = self::jourDuFormulaire();

        $bungalow = self::trouverBungalow($db, $demande['id_bungalow']);

        // Niveau 1 : validation (R1, R3, R4, R2)
        $erreurs = Validation::controler($db, $demande, $bungalow, $jour);

        // R7 : séjour minimal — seulement si la demande est valide
        if ($erreurs === [] && $bungalow !== null) {
            $erreurs = Validation::sejourMinimal($demande['arrivee'], $demande['depart']);
        }

        if ($erreurs !== []) {
            self::page([
                'saisie' => $demande,
                'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
                'message' => null,
            ]);
            return;
        }

        // Demande valide → devis (R8 à R12)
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
        $total = $net + $taxe;

        $lignes = [
            ['Bungalow', $bungalow['nom']],
            ['Séjour', "{$demande['arrivee']} → {$demande['depart']}"],
            ['Nuits', (string) $nbNuits],
            ['Sous-total', number_format($sousTotal, 0, ',', ' ') . ' Ar'],
            ['Remise', $choix['pct'] > 0
                ? "{$choix['type']} {$choix['pct']} % : " . number_format($remise, 0, ',', ' ') . ' Ar'
                : 'aucune'],
            ['Net', number_format($net, 0, ',', ' ') . ' Ar'],
            ['Taxe de séjour', number_format($taxe, 0, ',', ' ') . ' Ar (sur place)'],
            ['Total', number_format($total, 0, ',', ' ') . ' Ar'],
            ['Acompte', number_format($acompte, 0, ',', ' ') . ' Ar (en ligne)'],
        ];

        self::page([
            'saisie' => $demande,
            'resultat' => [
                'erreurs' => [],
                'lignes' => $lignes,
                'detail' => $detail,
                'reservable' => true,
            ],
            'message' => ['type' => 'ok', 'texte' => 'Demande acceptable.'],
        ]);
    }

    /** POST /reserver : réservation sûre (R15). */
    public static function reserver(): void
    {
        $db = Base::ouvrir();
        $demande = self::demande();
        $jour = self::jourDuFormulaire();

        $res = Reservation::reserver($db, $demande, $jour);

        if (!$res['ok']) {
            self::page([
                'saisie' => $demande,
                'resultat' => [
                    'erreurs' => [$res['message']],
                    'lignes' => [],
                    'detail' => [],
                    'reservable' => false,
                ],
                'message' => null,
            ]);
            return;
        }

        self::page([
            'saisie' => [],
            'resultat' => null,
            'message' => ['type' => 'ok', 'texte' => $res['message']],
        ]);
    }

    /** POST /annuler/@id : annulation (R13, R14). */
    public static function annuler(int $id): void
    {
        $db = Base::ouvrir();
        $jour = self::jourDuFormulaire();

        // Récupérer la réservation
        $stmt = $db->prepare('SELECT * FROM reservation WHERE id = ?');
        $stmt->execute([$id]);
        $resa = $stmt->fetch();

        if ($resa === false) {
            self::page(['message' => ['type' => 'erreur', 'texte' => 'Réservation inconnue.']]);
            return;
        }
        if ($resa['statut'] === 'ANNULEE') {
            self::page(['message' => ['type' => 'erreur', 'texte' => 'Cette réservation est déjà annulée.']]);
            return;
        }
        if ($jour >= $resa['depart']) {
            self::page(['message' => ['type' => 'erreur', 'texte' => 'Impossible d\'annuler : le séjour est terminé.']]);
            return;
        }

        // R13, R14 : calcul de la pénalité
        $calcul = Annulation::calculer((int) $resa['net'], (int) $resa['verse'], $resa['arrivee'], $jour);

        // Suppression logique
        $stmt = $db->prepare(
            "UPDATE reservation
             SET statut = 'ANNULEE',
                 penalite = :penalite,
                 remboursement = :remboursement,
                 annulee_le = :date
             WHERE id = :id"
        );
        $stmt->execute([
            ':penalite' => $calcul['penalite'],
            ':remboursement' => $calcul['remboursement'],
            ':date' => $jour,
            ':id' => $id,
        ]);

        $texte = "Annulation enregistrée. Pénalité : " . number_format($calcul['penalite'], 0, ',', ' ')
            . " Ar, remboursement : " . number_format($calcul['remboursement'], 0, ',', ' ')
            . " Ar, reste dû : " . number_format($calcul['reste_du'], 0, ',', ' ') . ' Ar.';

        self::page(['message' => ['type' => 'ok', 'texte' => $texte]]);
    }

    // ─── Helpers ───────────────────────────────────────────────────────────

    /** Affiche la page avec les variables transmises à la vue. */
    private static function page(array $extra = []): void
    {
        $db = Base::ouvrir();
        \Flight::render('accueil', $extra + [
            'bungalows' => $db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
            'reservations' => $db->query(
                'SELECT r.*, b.nom AS bungalow FROM reservation r
                 JOIN bungalow b ON b.id = r.id_bungalow
                 ORDER BY r.arrivee, r.id'
            )->fetchAll(),
            'jour' => self::jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    private static function demande(): array
    {
        $d = \Flight::request()->data;
        return [
            'id_bungalow' => (int) $d->id_bungalow,
            'nom_client' => trim((string) $d->nom_client),
            'email' => trim((string) $d->email),
            'arrivee' => (string) $d->arrivee,
            'depart' => (string) $d->depart,
            'adultes' => (int) $d->adultes,
            'enfants' => (int) $d->enfants,
        ];
    }

    /** Date du jour du formulaire (simulation). Par défaut : la vraie date du jour. */
    private static function jourDuFormulaire(): string
    {
        $jour = (string) (\Flight::request()->data->jour ?: \Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }

    /** Retourne la ligne bungalow ou null si le numéro n'existe pas. */
    private static function trouverBungalow(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }
}