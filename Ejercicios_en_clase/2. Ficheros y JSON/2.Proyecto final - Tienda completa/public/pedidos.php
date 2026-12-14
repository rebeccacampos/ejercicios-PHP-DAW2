<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../src/funciones.php";
$rutaPedidos = __DIR__ . "/../data/pedidos.json";

$pedidos = [];

if (file_exists($rutaPedidos)) {
    $contenido = file_get_contents($rutaPedidos);
    if ($contenido !== false && trim($contenido) !== "") {
        $decodificado = json_decode($contenido, true);
        if (is_array($decodificado)) {
            $pedidos = $decodificado;
        }
    }
}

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
    <br>
    <h3>Resumen de tus pedidos:</h3>

    <?php if (empty($pedidos)): ?>
        <p>No hay pedidos guardados todavía.</p>
    <?php else: ?>
        <?php foreach ($pedidos as $indice => $pedido): ?>
            <div class="resumen-pedido">
                <p>
                    <strong>Pedido #<?= escaparHTML($indice + 1) ?></strong> |
                    <strong>Fecha:</strong> <?= escaparHTML($pedido["fecha"] ?? "-") ?> |
                    <strong>Cliente:</strong> <?= escaparHTML($pedido["cliente"] ?? "-") ?>
                </p>

                <?php if (!empty($pedido["productos"]) && is_array($pedido["productos"])): ?>
                    <table>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Unidades</th>
                            <th>Subtotal</th>
                        </tr>
                        <?php foreach ($pedido["productos"] as $prod): ?>
                            <tr>
                                <td><?= escaparHTML($prod["nombre"] ?? "") ?></td>
                                <td><?= formatearImporte($prod["precio"] ?? 0) ?></td>
                                <td><?= escaparHTML($prod["cantidadEnCarrito"] ?? 0) ?></td>
                                <td><?= formatearImporte($prod["subtotalProducto"] ?? 0) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </table>
                <?php endif; ?>

                <p><strong>Calculando descuentos y envío:</strong></p>
                <p class="total-final">
                    <strong>Total: <?= formatearImporte($pedido["importeFinal"] ?? ($pedido["total"] ?? 0)) ?></strong>
                </p>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</body>

</html>