<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../src/funciones.php";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos realizados</title>
    <link rel="stylesheet" href="../style/style.css">
</head>
<body>
    <h1>Pedidos realizados</h1>
    <a href="index.php">Ir al catálogo</a> |
    <a href="carrito.php">Ir al carrito</a>
    <br><br>

    <?= mostrarPedidos() ?>
</body>
</html>