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


// ---- R14 : haute saison (seuils doublés) ----
// Vanille, 10 -> 15 août 2027, net 1 458 000, versé 438 000
// [date d'annulation, jours, pénalité, remboursement, reste dû]
$casHaute = [
    ['2027-07-13', 28, 0,       438000, 0],
    ['2027-07-28', 13, 1020600, 0,      582600],
    ['2027-08-06', 4,  1020600, 0,      582600],
    ['2027-08-07', 3,  1458000, 0,      1020000],
    ['2027-07-14', 27, 437400,  600,    0],       // 27 jours : encore 30 %
    ['2027-07-27', 14, 437400,  600,    0],       // 14 jours : encore 30 %
    ['2027-07-26', 15, 437400,  600,    0],
];
$echecsHaute = 0;
foreach ($casHaute as [$jourAnnulation, $jours, $penalite, $remb, $reste]) {
    $r = Annulation::calculer(1458000, 438000, '2027-08-10', $jourAnnulation);
    $ok = $r['jours'] === $jours && $r['penalite'] === $penalite
        && $r['remboursement'] === $remb && $r['reste_du'] === $reste;
    if (!$ok) {
        $echecsHaute++;
        echo "ECHEC haute saison $jourAnnulation : ", json_encode($r), "\n";
    }
}
echo $echecsHaute === 0 ? 'OK haute saison : ' . count($casHaute) . " cas\n" : "$echecsHaute échec(s)\n";

// Question 5 : 13 jours avant, arrivée le 14 juillet (moyenne) et le 15 juillet (haute)
$moyenne = Annulation::calculer(1000000, 0, '2027-07-14', '2027-07-01');
$haute   = Annulation::calculer(1000000, 0, '2027-07-15', '2027-07-02');
echo '14 juillet : ', $moyenne['pourcentage'], ' % ; 15 juillet : ', $haute['pourcentage'], " %\n";

// Seule la nuit d'arrivée compte : arrivée le 14 juillet (moyenne), séjour qui entre en haute saison
$seule = Annulation::calculer(1000000, 0, '2027-07-14', '2027-06-30');
echo 'Arrivée 14 juillet, 14 jours avant : ', $seule['pourcentage'], " % (attendu 0)\n";