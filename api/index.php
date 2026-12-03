<?php
// API: devuelve en JSON los años bisiestos del 2000 al 2100

$bisiestos = [];

for ($anio = 2000; $anio <= 2100; $anio++) {
    if (($anio % 4 == 0 && $anio % 100 != 0) || $anio % 400 == 0) {
        $bisiestos[] = $anio;
    }
}

header('Content-Type: application/json');
echo json_encode([
    'total'     => count($bisiestos),
    'bisiestos' => $bisiestos,
]);
