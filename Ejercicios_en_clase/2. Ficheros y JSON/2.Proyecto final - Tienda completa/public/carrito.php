<?php

// Esta página muestra los items que están en carrito (variable de sesión) y el formulario de pedido

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carga toda la gestión de POST (que a su vez incluye catálogo.php y funciones.php)
require_once __DIR__ . "/accion.php";

// Recupera los datos previos del formulario si hubo errores al intentar enviar el pedido
$formGuardado = $_SESSION["formPedido"] ?? [];
$clienteInput = $formGuardado["cliente"] ?? "";
$entregaInput = $formGuardado["entrega"] ?? "normal";
$pagoInput = $formGuardado["pago"] ?? "tarjeta";
$regaloInput = !empty($formGuardado["regalo"]);
unset($_SESSION["formPedido"]);

// Recupera y limpia los errores guardados en sesión tras una redirección
$erroresSesion = $_SESSION["erroresCarrito"] ?? [];
unset($_SESSION["erroresCarrito"]);

$carrito = $_SESSION["productosEnCarrito"] ?? [];
$totalCompra = $_SESSION["totalCompra"] ?? 0.0;

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de la compra</title>
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
    <h1>Carrito de la compra</h1>
    <a href="index.php">Ir al catálogo</a> |
    <a href="pedidos.php">Ver los pedidos</a>
    <br><br>

    <!-- Muestra errores sin perder la página -->
    <?= renderizarErroresHTML($erroresSesion) ?>

    <?php if (empty($carrito)): ?>
        <p>Tu carrito está vacío.</p>
    <?php else: ?>
        <table border="1" style="border-collapse: collapse;">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Unidades</th>
                <th>Subtotal</th>
            </tr>

            <?php foreach ($carrito as $p): ?>
                <tr>
                    <td><?= escaparHTML($p["nombre"] ?? "") ?></td>
                    <td><?= formatearImporte($p["precio"] ?? 0) ?></td>
                    <td><?= escaparHTML($p["cantidadEnCarrito"] ?? 0) ?></td>
                    <td><?= formatearImporte($p["subtotalProducto"] ?? 0) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
    <br>
    <!-- Botón para vaciar el carrito mediante POST -->
    <form action="carrito.php" method="POST">
        <input type="text" name="limpiarCarrito" value="true" hidden>
        <button type="submit">Limpiar carrito</button>
    </form>
    <br>
    <hr>

    <h3>Finaliza tu pedido:</h3>
    <form action="carrito.php" method="post">
        <label for="cliente">Nombre</label>
        <input type="text" name="cliente" id="cliente" value="<?= escaparHTML($clienteInput) ?>"><br><br>

        <p>
            <label for="entrega">Método de Entrega:</label><br>
            <select id="entrega" name="entrega">
                <option value="normal" <?= $entregaInput === "normal" ? "selected" : "" ?>>Normal (3,00 €)</option>
                <option value="urgente" <?= $entregaInput === "urgente" ? "selected" : "" ?>>Urgente (7,00 €)</option>
            </select>
        </p>

        <p>
            <strong>Forma de Pago:</strong><br>
            <label>
                <input type="radio" name="pago" value="tarjeta" <?= $pagoInput === "tarjeta" ? "checked" : "" ?>>
                Tarjeta
            </label><br>
            <label>
                <input type="radio" name="pago" value="transferencia" <?= $pagoInput === "transferencia" ? "checked" : "" ?>>
                Transferencia
            </label>
        </p>

        <p>
            <label>
                <input type="checkbox" name="regalo" value="1" <?= $regaloInput ? "checked" : "" ?>>
                Envolver para regalo (+2,00 €)
            </label>
        </p>
        <button type="submit" name="procesarPedido" value="true">Realizar Pedido</button>
    </form><br>
    <h3>Resumen de tu pedido:</h3>

    <?php
        $datosDesglose = [
            "cliente" => $clienteInput !== "" ? $clienteInput : "Cliente",
            "entrega" => $entregaInput,
            "pago" => $pagoInput,
            "regalo" => $regaloInput,
        ];
        $resumenCarrito = !empty($carrito)
            ? procesarCalculosPedido($productos ?? [], $datosDesglose, $carrito)
            : null;
    ?>

    <?php if (is_array($resumenCarrito) && !empty($resumenCarrito["todoOK"])): ?>
        <div>
            <p>Subtotal productos: <?= formatearImporte($resumenCarrito["subtotal"]) ?></p>
            <p>Descuento (10% si subtotal &ge; 100 &euro;): -<?= formatearImporte($resumenCarrito["descuento"]) ?></p>
            <p>Subtotal tras descuento: <?= formatearImporte($resumenCarrito["subtotalConDescuento"]) ?></p>
            <p>
                Coste de envío: <?= formatearImporte($resumenCarrito["costeEnvio"]) ?>
                <?= !empty($resumenCarrito["activadoEnvioGratis"]) ? "(Envío gratis aplicado)" : "" ?>
            </p>
            <p>Envoltorio de regalo: <?= formatearImporte($resumenCarrito["costeRegalo"]) ?></p>
            <p><strong>Total a pagar: <?= formatearImporte($resumenCarrito["total"]) ?></strong></p>
        </div>
    <?php else: ?>
        <p><strong>Total del carrito: <?= formatearImporte($totalCompra) ?></strong></p>
    <?php endif; ?>

</body>

</html>