<?php
$lenguajes = [
        "PHP" => [
                "year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => "img/php.svg",
                "web" => "https://www.php.net"
        ],
        "Java" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => "img/java.svg",
                "web" => "https://www.java.com"
        ],
        "Python" => [
                "year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => "img/python.svg",
                "web" => "https://www.python.org"
        ],
        "JavaScript" => [
                "year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => "img/javascript.svg",
                "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
        ],
        "C" => [
                "year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => "img/c.svg",
                "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
        ],
        "Kotlin" => [
                "year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => "img/kotlin.svg",
                "web" => "https://kotlinlang.org"
        ],
        "Pascal" => [
                "year" => 1970,
                "descripcion" => "Lenguaje estructurado orientado a la enseñanza",
                "imagen" => "img/php.svg",
                "web" => "https://freepascal.org"
        ]
];

;


$numeroLenguajes = count($lenguajes);
$html_tarjetas_lenguajes = "";

foreach ($lenguajes as $lenguaje => $datos) {

    $html_tarjetas_lenguajes .= <<<HTML
<div class="col-4">
    <div class="card h-100">
        <img src="{$datos['imagen']}"
             alt="{$lenguaje}"
             class="card-img-top w-25 mx-auto mt-3">
        <div class="card-body text-center d-flex flex-column">

            <h3>{$lenguaje}</h3>

            <p class="card-text text-secondary">
                Año de aparición: {$datos['year']}
            </p>

            <p class="card-text">
               {$datos["descripcion"]}
            </p>

            <a href="{$datos["web"]}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary mt-auto">
                Página oficial
            </a>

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
    <title>Catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Catálogo de lenguajes de programación</h1>

    <p>Total de lenguajes en el catálogo: <?php echo $numeroLenguajes; ?></p>

    <hr>
<div class="row g-3">

    <?=$html_tarjetas_lenguajes?>

</div>


</div>

</body>
</html>