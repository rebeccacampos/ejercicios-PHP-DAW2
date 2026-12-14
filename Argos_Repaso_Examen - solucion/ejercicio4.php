<!doctype html><html lang="es">
    <head>
        <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
        <title>4 · Sensores</title><link rel="stylesheet" href="estilo.css">
        </head>
<body>

<h1>4 · Sensores</h1>

<?php
$modulos = [
    ["nombre" => "Puente de mando", "lecturas" => [22, 24, 23]],
    ["nombre" => "Sala de máquinas", "lecturas" => [35, 38, 41]],
    ["nombre" => "Enfermería", "lecturas" => [21, 22, 23]],
    ["nombre" => "Reactor", "lecturas" => [42, 45, 48]]
];
function calcularMedia(array $lecturas) { // faltaba el tipo de dato del parámetro 
    $suma = 0;
    foreach ($lecturas as $temperatura) {
        $suma += $temperatura; // no está haciendo correctamente el sumatorio
    }
    $media = $suma / count($lecturas);
    return $media; //  error: necesitamos que devuelva la media para poder utilizarla después
    //echo $media; // error: la media ya se esta mostrando abajo y mo tiene sentido mostrarlo aquí ya que el objetivo de la funcion es devolver el dato
}
$alertas = 0; // error: faltaba el punto y coma
foreach ($modulos as $modulo) {
    $nombre = $modulo["nombre"];
    $lecturas = $modulo["lecturas"]; // error los datos se encuentran en "lecturas" no en temperaturas
    $media = calcularMedia($lecturas); // tiene que devolver un valor porque sino da error y le falta el parametro de entrada que es un array
    echo "<p>$nombre $media Cº";
    if ($media < 30) {
        echo " (alerta)";
        $alertas++;
    }
    echo "</p>";
}
echo "<h2>Total de alertas: $alertas</h2>";
?>
<p><a href="index.html">Volver al centro de mando</a></p></body></html>
