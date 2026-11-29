<?php 

require_once __DIR__ . "/../src/funciones.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
    <h1>Pedidos realizados: </h1>
    <?php echo mostrarPedidos() ?>
    <br><a href="comprar.php">Ir al catalogo</a>
</body>
</html>