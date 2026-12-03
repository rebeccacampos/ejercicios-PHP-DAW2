<?php

// Esta página gestiona POST y redirecciones

// comprobación de si ya hay una sesión activa antes de llamar a session_start()
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../src/catalogo.php";
require_once __DIR__ . "/../src/funciones.php";

// Se inicializa el carrito solo si todavía no existe en la sesión
if (!isset($_SESSION["productosEnCarrito"])) {
    $_SESSION["productosEnCarrito"] = [];
    $_SESSION["totalCompra"] = 0;
}

// 2. Solo intentamos leer el $_POST si la petición viene de un formulario POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Limpiar carrito y redirigir (PRG)
    if (isset($_POST["limpiarCarrito"])) {
        limpiarCarritoV1($_SESSION["productosEnCarrito"]);
        
        $_SESSION["totalCompra"] = 0;
        
        header("Location: carrito.php", true, 303);
        exit;
    }

    // Añadir producto al carrito
    if (isset($_POST["idAñadir"]) && isset($_POST["unidadesAñadir"])) {
        $idAñadir = $_POST["idAñadir"];
        $unidadesAñadir = $_POST["unidadesAñadir"];

        $resultadoAñadir = añadirProductoAlCarrito($productos, $_SESSION["productosEnCarrito"], $idAñadir, $unidadesAñadir);

        if ($resultadoAñadir["ok"]) {
            $_SESSION["totalCompra"] = calcularTotalCarrito($_SESSION["productosEnCarrito"]);
        } else {
            $_SESSION["erroresCarrito"] = $resultadoAñadir["errores"];
        }

        // Redirección PRG para evitar duplicados al recargar
        header("Location: carrito.php", true, 303);
        exit;
    }

    // Procesar pedido usando los cálculos validados
    if (isset($_POST["procesarPedido"])) {
        $datosUsuario = [
            "cliente" => $_POST["cliente"] ?? "",
            "entrega" => $_POST["entrega"] ?? "normal",
            "pago" => $_POST["pago"] ?? "tarjeta",
            "regalo" => isset($_POST["regalo"]),
        ];

        $calculos = procesarCalculosPedido($productos, $datosUsuario, $_SESSION["productosEnCarrito"]);

        if ($calculos["todoOK"]) {
            $_SESSION["totalCompra"] = $calculos["total"];
            echo procesarPedido($_SESSION["productosEnCarrito"], $_SESSION["totalCompra"]);
            limpiarCarritoV1($_SESSION["productosEnCarrito"]);
            $_SESSION["totalCompra"] = 0;
        } else {
            $_SESSION["erroresCarrito"] = $calculos["errores"];
            $_SESSION["formPedido"] = $datosUsuario; // para que el usuario no pierda lo que había escrito o seleccionado al volver a ver el formulario
            header("Location: carrito.php", true, 303);
            exit;
        }
    }
}