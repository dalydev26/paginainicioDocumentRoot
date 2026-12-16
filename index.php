<?php
// Array asociativo (lenguaje => año) con un lenguaje nuevo añadido ("Pascal" => 1970)
    $lenguajes = [
    "PHP" => 1995,
    "Java" => 1995,
    "Python" => 1991,
    "JavaScript" => 1995,
    "C" => 1972,
    "Kotlin" => 2011
];
;

// Cálculo dinámico de antigüedad y conteo total
$anioActual = (int) date("Y");
$numeroLenguajes = count($lenguajes);
$html_tarjetas_lenguajes = "";

foreach ($lenguajes as $nombre => $anio) {
    $antiguedad = $anioActual - $anio;

    $html_tarjetas_lenguajes .= <<<HTML
    <div class="col-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <div class="display-6 text-primary">&lt;/&gt;</div>
                <h3 class="card-title">$nombre</h3>
                <p class="card-text text-secondary mb-1">Año de aparición: <span class="fw-bold fs-4">$anio</span></p>
                <p class="card-text text-secondary">Antigüedad: <span class="fw-bold">$antiguedad años</span></p>
            </div>
        </div>
    </div>
HTML;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h1>Lenguajes de programación</h1>

    <p>Tenemos <?=$numeroLenguajes?> lenguajes en nuestro catálogo.</p>

    <hr>

    <div class="row g-3">
        <?=$html_tarjetas_lenguajes?>
    </div>

</div>

</body>
</html>
