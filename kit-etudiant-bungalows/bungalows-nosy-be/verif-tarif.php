<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Tarif;

// [prix de base, nuit, prix attendu]
$cas = [
    [180000, '2027-02-04', 180000],  // jeudi, basse saison
    [180000, '2027-02-05', 216000],  // vendredi : +20 %
    [180000, '2027-02-06', 216000],  // samedi : +20 %
    [180000, '2027-02-07', 180000],  // dimanche
    [180000, '2027-07-16', 324000],  // vendredi en haute saison : 150 % x 120 %
    [250000, '2027-02-05', 300000],  // Baobab, vendredi
    [120000, '2027-01-15', 144000],  // Ylang, vendredi, basse saison
    [1,      '2027-08-10', 2],       // arrondi : 1,5 devient 2 (0,5 vers le haut)
    [1,      '2027-02-04', 1],
];

$echecs = 0;
foreach ($cas as [$base, $nuit, $attendu]) {
    $obtenu = Tarif::prixNuit($base, $nuit);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC $base $nuit : $obtenu (attendu $attendu)\n";
    }
}
echo $echecs === 0 ? 'OK : ' . count($cas) . " cas\n" : "$echecs échec(s)\n";

// Exemple A du TP : Vanille du 4 au 7 février 2027, sous-total 612 000
$detail = Tarif::detail(180000, '2027-02-04', '2027-02-07');
echo 'Sous-total : ', array_sum(array_column($detail, 1)), " (attendu 612000)\n";