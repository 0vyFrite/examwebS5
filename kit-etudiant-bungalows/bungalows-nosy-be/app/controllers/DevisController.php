<?php

declare(strict_types=1);

namespace app\controllers;

use Bungalows\Validation;
use Flight;
use flight\database\PdoWrapper;


final class DevisController
{
    public function __construct(private PdoWrapper $db)
    {
    }

    /** GET / : page d'accueil. */
    public function accueil(): void
    {
        $this->page();
    }

    /** POST /devis : contrôle la demande (niveau 1), puis calculera le devis (niveau 2). */
    public function devis(): void
    {
        $demande = $this->demande();
        $jour = $this->jourDuFormulaire();

        $stmt = $this->db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $stmt->execute([$demande['id_bungalow']]);
        $bungalow = $stmt->fetch() ?: null;

        $erreurs = Validation::controler($demande, $bungalow, $jour);
        // Niveau 1, personne B : la disponibilité (R2) sera contrôlée ici.

        $this->page([
            'saisie' => $demande,
            'resultat' => ['erreurs' => $erreurs, 'lignes' => [], 'detail' => [], 'reservable' => false],
            'message' => $erreurs === [] ? ['type' => 'ok', 'texte' => 'Demande acceptable.'] : null,
        ]);
    }

    /** Affiche la page. */
    private function page(array $extra = []): void
    {
        Flight::render('accueil', $extra + [
            'bungalows' => $this->db->query('SELECT * FROM bungalow ORDER BY id')->fetchAll(),
            'reservations' => $this->db->query('SELECT r.*, b.nom AS bungalow FROM reservation r JOIN bungalow b ON b.id = r.id_bungalow ORDER BY r.arrivee, r.id')->fetchAll(),
            'jour' => $this->jourDuFormulaire(),
            'saisie' => [],
            'resultat' => null,
            'message' => null,
        ]);
    }

    /** Lit les champs du formulaire de demande de séjour. */
    private function demande(): array
    {
        $d = Flight::request()->data;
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
    private function jourDuFormulaire(): string
    {
        $jour = (string) (Flight::request()->data->jour ?: Flight::request()->query->jour);
        return $jour !== '' ? $jour : date('Y-m-d');
    }
}