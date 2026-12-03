<?php 

session_start();
require_once __DIR__ . "/../src/funciones.php";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos realizados</title>
</head>
<body>
    
    <h1>Pedidos realizados: </h1>
    <p>
        <a href="index.php">Ir al catálogo</a> |
        <a href="carrito.php">Ir al carrito</a>
    </p>

    <?php echo mostrarPedidos() ?>
</body>
</html>