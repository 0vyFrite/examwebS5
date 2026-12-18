<?php
require __DIR__ . '/vendor/autoload.php';

use Bungalows\Saisons;

$cas = [
    '2027-04-30' => 100, '2027-05-01' => 120, '2027-07-14' => 120,
    '2027-07-15' => 150, '2027-09-15' => 150, '2027-09-16' => 120,
    '2027-11-30' => 120, '2027-12-01' => 100, '2027-12-14' => 100,
    '2027-12-15' => 150, '2027-12-31' => 150, '2028-01-01' => 150,
    '2028-01-05' => 150, '2028-01-06' => 100, '2028-02-29' => 100,
    '2027-02-04' => 100, '2027-08-10' => 150,
];

$echecs = 0;
foreach ($cas as $date => $attendu) {
    $obtenu = Saisons::coefficient($date);
    if ($obtenu !== $attendu) {
        $echecs++;
        echo "ECHEC $date : $obtenu (attendu $attendu)\n";
    }
}
echo $echecs === 0 ? 'OK : ' . count($cas) . " cas\n" : "$echecs échec(s)\n";