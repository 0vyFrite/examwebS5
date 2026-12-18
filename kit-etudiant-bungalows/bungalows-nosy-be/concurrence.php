<?php
declare(strict_types=1);
// Preuve de concurrence (R15). Usage : php concurrence.php

require __DIR__ . '/vendor/autoload.php';

use Bungalows\Base;
use Bungalows\Disponibilite;
use Bungalows\Reservation;

$chemin = __DIR__ . '/data/bungalows.sqlite';

// ─── (a) Sans verrou : double réservation possible ─────────────────────────
echo "=== (a) Sans verrou ===\n";
@unlink($chemin);

$db1 = new PDO('sqlite:' . $chemin);
$db2 = new PDO('sqlite:' . $chemin);
$db1->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$db1->exec(file_get_contents(__DIR__ . '/schema.sql'));
$db1->exec(file_get_contents(__DIR__ . '/seed.sql'));

// Les deux lisent « libre » avant qu'aucune n'insère
$libre1 = Disponibilite::estLibre($db1, 1, '2027-05-01', '2027-05-05');
$libre2 = Disponibilite::estLibre($db2, 1, '2027-05-01', '2027-05-05');
echo "db1 libre : " . ($libre1 ? 'oui' : 'non') . "\n";
echo "db2 libre : " . ($libre2 ? 'oui' : 'non') . "\n";

// Les deux insèrent → double réservation
$db1->exec("INSERT INTO reservation (id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le)
            VALUES (1,'Client 1','c1@exemple.mg','2027-05-01','2027-05-05',2,0,'CONFIRMEE',480000,16000,144000,'2026-12-18')");
$db2->exec("INSERT INTO reservation (id_bungalow,nom_client,email,arrivee,depart,adultes,enfants,statut,net,taxe,verse,cree_le)
            VALUES (1,'Client 2','c2@exemple.mg','2027-05-01','2027-05-05',2,0,'CONFIRMEE',480000,16000,144000,'2026-12-18')");

$n = (int) $db1->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow=1 AND arrivee='2027-05-01'")->fetchColumn();
echo "Réservations en conflit : $n (double réservation !)\n\n";

// ─── (b) Avec BEGIN IMMEDIATE : la seconde est refusée ─────────────────────
echo "=== (b) Avec BEGIN IMMEDIATE ===\n";
@unlink($chemin);

$db = Base::ouvrir();

$demande = [
    'id_bungalow' => 1,
    'nom_client' => 'Client 3',
    'email' => 'c3@exemple.mg',
    'arrivee' => '2027-06-01',
    'depart' => '2027-06-05',
    'adultes' => 2,
    'enfants' => 0,
];

// Première réservation (verrouille et insère)
$r1 = Reservation::reserver($db, $demande, '2026-12-18');
echo "1re : " . ($r1['ok'] ? 'OK' : 'REFUS') . " — {$r1['message']}\n";

// Deuxième réservation identique (doit être refusée)
$r2 = Reservation::reserver($db, $demande, '2026-12-18');
echo "2e  : " . ($r2['ok'] ? 'OK' : 'REFUS') . " — {$r2['message']}\n";

$n = (int) $db->query("SELECT COUNT(*) FROM reservation WHERE id_bungalow=1 AND arrivee='2027-06-01'")->fetchColumn();
echo "Réservations en conflit : $n (doit être 1)\n";