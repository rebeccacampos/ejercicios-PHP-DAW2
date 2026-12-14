<?php
// TODO: implementar recepción, validación y lógica del ejercicio.

    $nombre = "No indicado"; 
    $edad = null;
    $especialidad = "No indicada";
    $experiencia = null;
    $asignacion = "No indicada";
    $formularioEnviado = false;
    $datosValidados = false;

// comprobación del método
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formularioEnviado = true;
    $nombre = trim((string) ($_POST['nombre'] ?? '')); 
    $edad = $_POST['edad'] ?? null;
    $especialidad = $_POST['especialidad'] ?? null;
    $experiencia = $_POST['experiencia'] ?? 0;

    $validacion = [
        "nombre" => false,
        "edad" => false,
        "especialidad" => false,
        "experiencia" => false
    ];

    $errores = [];

    // comprobación de que el nomnbre no está vacío
    if ($nombre != "") {
        $validacion["nombre"] = true;
    } else {
        $errores[] = "El campo del nombre no puede estar vacío ";
    }

    // comprobacion edad entera de 18 a 70
    $edadEsInt = filter_var((int) $edad, FILTER_VALIDATE_INT);
    if ($edad != null && $edadEsInt && $edad >= 18 && $edad <= 70) {
        $validacion["edad"] = true;
    } else {
        $errores[] .= "El campo edad tiene que estar entre 18 y 70 años";
    }

    // comprobacion de que la especialidad está entre 
        // entre ingenieria, medicina, seguridad y ciencia
    $especialidades = ['ingenieria', 'medicina', 'seguridad', 'ciencia'];
    $especialidadDisponible = in_array($especialidad, $especialidades);
    if ($especialidad != null && $especialidadDisponible) {
        $validacion["especialidad"] = true;
    } else {
        $errores[] .= "La especialidad tiene que ser ingenieria, medicina, seguridad  o ciencia ";
    }

    // comprobación de que la experiencia es un numero entero entre
        // 0 y edad menos que 18 
    
    $experienciaEsInt = filter_var((int) $experiencia, FILTER_VALIDATE_INT);
    if ($experiencia != null 
            && $experienciaEsInt
            && $experiencia > 0 
            && $experiencia < $edad -18) {
        $validacion["experiencia"] = true;
    } else {
        $edadParaImprimir = (int) $edad - 18;
        $errores[] .= "El campo experiencia tiene que estar entre 0 y   {$edadParaImprimir}";
    }

    // calculo de la asignación en función de la experiencia    
                // menos de 3 años, evacuación y apoyo logístico; de 3 a 9, defensa de la estación; desde 10, operaciones especiales.
    if ($experiencia < 3) {
        $asignacion = "Evacuación y apoyo logístico";
    } else if ($experiencia >=3 && $experiencia <= 9) {
        $asignacion = "Defensa de la estación";
    } else if ($experiencia >= 10){
        $asignacion = "Operaciones especiales";
    } else {
        $asignacion = "No asignado";
    }

    if ($validacion["nombre"] == true && 
        $validacion["edad"] == true &&
        $validacion["especialidad"] == true &&
        $validacion["experiencia"] == true) {
            $datosValidados = true;
        }
}


?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Movilización</title>
    <link rel="stylesheet" href="estilo.css">
</head>

<body>
    <h1>Movilización</h1>
    <section>
        <h2>Resultado del registro</h2>
        <?php // TODO: mostrar ficha o errores. 
        if ($formularioEnviado) {
            // Si hay errores, muestra un aviso y no pr oceses el registro. 
            if (!empty($errores) && $datosValidados == false) {
                foreach($errores as $error) {
                    echo "<p>" . htmlspecialchars($error) . "</p>";
                }
            // Si es válido, muestra todos los datos y la asignación: 
            } else {
                echo "<p> Los datos registrados son: </p> ";
                echo "Nombre: {$nombre} | Edad: {$edad} | Especialidad: {$especialidad} | Experiencia: {$experiencia} | Asignación: {$asignacion}";
            }
        } else {
            echo "No se han enviado los datos";
        }
        
        ?>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>