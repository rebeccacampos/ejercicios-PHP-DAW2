<?php
// TODO: implementar recepción, validación y lógica del ejercicio.
require_once __DIR__ . "/funciones.php";

//Recibe por POST 
    // destino (no vacío), distancia (numérica positiva), 
    // velocidad (entero de 1 a 9), energia (numérica no negativa). 
$destino = $_POST["destino"] ?? null;
$distancia = $_POST["distancia"] ?? null;
$velocidad = $_POST["velocidad"] ?? null;
$energia = $_POST["energia"] ?? null;

$destinos = ["Vulcano", "Andorria", "Qo'noS", "Risa", "Ceti Alpha V", "Talos IV", "Delta IX"];

$formEnviado = false;
$datosCorrectos = false;
$errores = [];

// comprobación y validación de los campos -> Comprueba el método y valida los campos. 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $formEnviado = true;

    if ($destino === null 
        || $distancia === null 
        || $velocidad === null
        || $energia === null) {
        $errores[] = "Todos los campos deben tener un dato válido, no pueden estar vacios";
    }

    if (!in_array($destino, $destinos)) {
        $errores[] = "El destino tiene que estar entre los destinos disponibles";
    }

    if (!filter_var((int) $distancia, FILTER_VALIDATE_INT)
        || !filter_var((int) $velocidad, FILTER_VALIDATE_INT)
        || !filter_var((int) $energia, FILTER_VALIDATE_INT)) {
        
        $errores[] = "Todos los campos deben ser un numero entero para poder enviar el formulario";
    }

    if ($distancia <= 0) {
        $errores[] = "La distancia tiene que ser un valor positivo, mayor que 0";
    }

    if ($velocidad < 1 || $velocidad > 9) {
        $errores[] = "La velocidad tiene que ser un número entre 1  y 9";
    }

    if ($energia < 0) {
        $errores[] = "La energia tiene que ser un valor numérico positivo";
    }

    if (empty($errores)) {
        $datosCorrectos = true; 
    }

}

?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Evacuación</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h1>Evacuación</h1>
    <section>
        <h2>Resultado del cálculo</h2>
        <?php // TODO: mostrar datos, cálculos y autorización.

        /* Si son incorrectos, muestra error sin calcular. */

        /* Utiliza las cuatro funciones, sin duplicar sus cálculos, y muestra
        destino, datos y resultados con hasta dos decimales. 

        /* Emite «Evacuación autorizada» o «Evacuación denegada» según la viabilidad. */
        
            if ($datosCorrectos && $formEnviado) {
                $duracion = round(calcularDuracion($distancia, $velocidad), 2);
                $consumo = round(calcularConsumo($distancia, $velocidad), 2);
                $energiaRestante = round(calcularEnergiaRestante($energia, $consumo), 2);
                $viable = esViajeViable($energia, $consumo);

                $distancia = round($distancia, 2);
                $velocidad = round($velocidad, 2);
                $energia = round($energia, 2);

                echo "Destino: $destino";
                echo "<p> Los datos son: DISTANCIA: $distancia | VELOCIDAD: $velocidad | ENERGIA: $energia </p>";
                echo "<p> Los resultados son: DURACION: $duracion años | CONSUMO: $consumo | ENERGIA RESTANTE: $energiaRestante </p>";
                if ($viable) {
                    echo "<p>Evacuacion autorizada </p>";
                } else {
                    echo "<p>Evacuación denegada </p>";
                }
            } else {
                echo "<p>No se han podido enviar los datos revisa los errores: </p>";
                foreach($errores as $e) {
                    echo "<p>" . $e . "</p>";
                }
            }


        ?>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>