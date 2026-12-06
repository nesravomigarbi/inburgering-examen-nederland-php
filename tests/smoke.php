<?php
require __DIR__ . '/../src/Dataset.php';
use NesraVomigarbi\InburgeringExamenNederland\Dataset;
if (Dataset::naturalisations(2025, 'Totaal') !== 55987) exit(1);
if (count(Dataset::naturalisations(null, 'Optie')) !== 41) exit(1);
foreach (Dataset::TABLES as $t) { if (!Dataset::table($t)) exit(1); }
echo "ok\n";
