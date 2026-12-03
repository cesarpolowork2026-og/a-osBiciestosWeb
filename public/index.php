<?php
// Si piden /api, respondemos con la API
if (strpos($_SERVER['REQUEST_URI'], '/api') === 0) {
    require __DIR__ . '/../api/index.php';
    exit;
}

// Calcular los años bisiestos del 2000 al 2100
$bisiestos = [];

for ($anio = 2000; $anio <= 2100; $anio++) {
    if (($anio % 4 == 0 && $anio % 100 != 0) || $anio % 400 == 0) {
        $bisiestos[] = $anio;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Años bisiestos 2000 - 2100</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; background: #f0f4f8; }
        li   { display: inline-block; margin: 5px; padding: 10px; background: #cfe2ff; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>Años bisiestos del 2000 al 2100</h1>
    <p>Total: <?php echo count($bisiestos); ?> años</p>

    <ul>
        <?php foreach ($bisiestos as $anio) { ?>
            <li><?php echo $anio; ?></li>
        <?php } ?>
    </ul>

    <p><a href="/api">Ver en JSON (/api)</a></p>
</body>
</html>
