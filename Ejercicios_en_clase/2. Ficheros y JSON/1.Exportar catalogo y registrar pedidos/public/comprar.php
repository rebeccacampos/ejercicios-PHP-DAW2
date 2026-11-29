<?php
$rutaCatalogo =  __DIR__ . "/../data/catalogo.json";
$datosJSON = file_get_contents($rutaCatalogo);
/*

Lee el contenido completo de un archivo (o de una ruta/URL) 
y lo devuelve como una cadena de texto (string) en una sola llamada. 

Si ocurre un error (por ejemplo, el archivo no existe o no hay permisos de lectura), 
devuelve false.

*/

if ($datosJSON === false) {
    // Gestionar el error de lectura
} else {
    $datosPHP = json_decode($datosJSON, true);
}

session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Catalogo de la tienda</h1>
    <a href="carrito.php">Ir al carrito</a>
    <br>
    <br>
    <table border="1" style="border-collapse: collapse;">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Comprar</th>
        </tr>

        <?php foreach ($datosPHP as $p): ?>
            <tr>
                <td><?php echo $p["id"] ?></td>
                <td><?php echo $p["nombre"] ?></td>
                <td><?php echo $p["precio"] ?></td>
                <td><?php echo $p["stock"] ?></td>
                <td>
                    <form action="carrito.php" method="post">
                        <input type="hidden" name="idAñadir" value="<?php echo $p["id"]; ?>">
                        <input id="unidadesAñadir" name="unidadesAñadir" type="number" min="0" value="1" required>
                        <button type="submit">Añadir</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
    <br><a href="pedidos.php">Ver los pedidos</a>
</body>

</html>