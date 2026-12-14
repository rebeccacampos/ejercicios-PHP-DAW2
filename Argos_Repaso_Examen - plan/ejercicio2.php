<?php
// TODO: implementar recepción, validación y lógica del ejercicio.
// almacena estos datos ficticios en un array multidimensional
// de arrays asociativos. 
// Recorre el array 
// muestra todos los campos y el nivel de amenaza calculado:
// 0 naves, Seguro; 1–5, Bajo; 6–15, Alto; más de 15, Crítico.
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
            <tbody><?php // TODO: generar filas de planetas. 
                    ?></tbody>
        </table>
        <p><?php // TODO: mensajes y estadísticas. 
            ?></p>
    </section>
    <p><a href="index.html">Volver al centro de mando</a></p>
</body>

</html>