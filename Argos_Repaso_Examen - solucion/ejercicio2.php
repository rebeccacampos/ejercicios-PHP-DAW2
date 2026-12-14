<?php
// TODO: implementar recepción, validación y lógica del ejercicio.

$planetas = [
    ["nombre" => "Vulcano", "sector" => "Alfa", "distancia" => 16, 
    "navesHostiles" => 0, "habitable" => "Si"],

    ["nombre" => "Andoria", "sector" => "Alfa", "distancia" => 11, 
    "navesHostiles" => 3, "habitable" => "Si"],

    ["nombre" => "Qo'noS ", "sector" => "Beta", "distancia" => 90, 
    "navesHostiles" => 12, "habitable" => "Si"],

    ["nombre" => "Risa", "sector" => "Alfa", "distancia" => 45, 
    "navesHostiles" => 0, "habitable" => "Si"],

    ["nombre" => "Ceti Alpha V", "sector" => "Beta", "distancia" => 75, 
    "navesHostiles" => 25, "habitable" => "No"],

    ["nombre" => "Talos IV", "sector" => "Beta", "distancia" => 120, 
    "navesHostiles" => 8, "habitable" => "Si"],

    ["nombre" => "Delta IX", "sector" => "Delta", "distancia" => 250, 
    "navesHostiles" => 42, "habitable" => "No"]
];

// recoger los datos del form
$sector = $_GET["sector"] ?? "";
$distancia_max = $GET["distancia_max"] ?? null;
$validaciones = [
    "sector" => false,
    "distancia_max" => false
];
$errores = [];
$sectores = ["Alfa", "Beta", "Delta"];
$planetasFiltrados = [];
$existenCoincidencias = false;

// Validacion del sector 
if (isset($sector) && in_array($sector, $sectores)) {
    $validaciones["sector"] = true;
} else {
    $errores[] = "El sector indicado no es válido"; 
}

// Validación de que la distancia máxima sea numérica y no negativa; 
//muestra error si son inválidos.
if (isset($distancia_max) && $distancia_max >= 0 && is_int((int) $distancia_max))  {
    $validaciones["distancia_max"] = true;
} else {
    $errores[] .= "La distancia máxima no es válida, debe ser numérica y no negativa";
}
// validaciones correctas?
if ($validaciones["distancia_max"] && $validaciones["sector"]) {
    /* Muestra únicamente planetas que cumplan ambos filtros. 
    Si faltan o están vacíos, no apliques el filtro correspondiente. */
    foreach ($planetas as $planeta) {
        if ($planeta["sector"] === $sector && $planeta["distancia"] <= $distancia_max) {
            array_push($planetasFiltrados, $planeta); 
            $existenCoincidencias = true;
        }
    }

    if ($existenCoincidencias == false) {
        // Si no hay coincidencias, informa de ello
        array_push($planetasFiltrados, "No existen coincidencias");
    }

} 

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Vigilancia galáctica</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h1>Vigilancia galáctica</h1>
    <section>
        <table>
            <thead>
                <tr>
                    <th>Planeta</th>
                    <th>Sector</th>
                    <th>Distancia</th>
                    <th>Naves</th>
                    <th>Habitable</th>
                    <th>Amenaza</th>
                </tr>
            </thead>
            <tbody>
                <?php // TODO: generar filas de planetas. 
                $planetasVisibles = empty($errores) ? $planetasFiltrados : $planetas;
                $numPlanetas = count($planetasVisibles);
                $sumaNaves = 0;
                $numAmenazaCritica = 0;
                $sumaDistancias = 0;
                

                foreach($planetasVisibles as $p) {
                    $amenaza = "";
                    $sumaNaves += $p["navesHostiles"];
                    $sumaDistancias += $p["distancia"];

                    if ($p["navesHostiles"] === 0) {
                        $amenaza = "Seguro";
                    } else if ($p["navesHostiles"] >=1 && $p["navesHostiles"] <= 5) {
                        $amenaza = "Bajo";
                    } else if ($p["navesHostiles"] >=15) {
                        $amenaza = "Crítico";
                        $numAmenazaCritica += 1; 
                    }

                    echo "<tr>" .
                    "<td>" . $p["nombre"] . "</td>" .
                    "<td>" . $p["sector"] . "</td>" .
                    "<td>" . $p["distancia"] . "</td>" .
                    "<td>" . $p["navesHostiles"] . "</td>" .
                    "<td>" . $p["habitable"] . "</td>" .
                    "<td>" . $amenaza . "</td>"
                    . "</tr>";
                }
                
                ?>
            </tbody>
        </table>
        <p>
            <?php // TODO: mensajes y estadísticas. 
            if (!empty($errores)) {
                foreach($errores as $e) {
                    echo "<p>" . $e . "</p>";
                }
            } else {
                $sectorEscapado = htmlspecialchars($sector);
                $distanciaEscapada = htmlspecialchars($distancia_max);
                $distanciaMedia = $sumaDistancias / $numPlanetas;
                echo "<p>Filtro: $sectorEscapado y distancia máxima $distanciaEscpada AL: </p>"; 
                echo "<p>Planetas: $numPlanetas | Naves hostiles: $sumaNaves | Planetas con amenaza critica: $numAmenazaCritica | Distancia media: $distanciaMedia </p>";
            }          
            ?>
        </p>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>