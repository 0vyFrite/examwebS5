<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Annulation;

// Rakoto : Ylang, 10 -> 14 janvier 2027, net 456 000, versé 137 000
// [date d'annulation, jours, pénalité, remboursement, reste dû]
$cas = [
    ['2026-12-27', 14, 0,      137000, 0],
    ['2027-01-03', 7,  136800, 200,    0],
    ['2027-01-05', 5,  319200, 0,      182200],
    ['2026-12-28', 13, 136800, 200,    0],      // 13 jours : encore 30 %
    ['2027-01-04', 6,  319200, 0,      182200], // 6 jours : encore 70 %
    ['2027-01-08', 2,  319200, 0,      182200], // 2 jours : encore 70 %
    ['2027-01-09', 1,  456000, 0,      319000], // 1 jour : 100 %
    ['2027-01-10', 0,  456000, 0,      319000], // jour d'arrivée : 100 %
];

$echecs = 0;
foreach ($cas as [$jourAnnulation, $jours, $penalite, $remb, $reste]) {
    $r = Annulation::calculer(456000, 137000, '2027-01-10', $jourAnnulation);
    $ok = $r['jours'] === $jours && $r['penalite'] === $penalite
        && $r['remboursement'] === $remb && $r['reste_du'] === $reste;
    if (!$ok) {
        $echecs++;
        echo "ECHEC $jourAnnulation : ", json_encode($r), "\n";
    }
}
echo $echecs === 0 ? 'OK : ' . count($cas) . " cas\n" : "$echecs échec(s)\n";