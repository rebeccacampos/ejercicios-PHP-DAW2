<?php
session_start();
require_once __DIR__ . "/../src/catalogo.php";
require_once __DIR__ . "/../src/funciones.php";

//$_SESSION["productosEnCarrito"] = [];
//$_SESSION["idAñadir"] = $_POST["idAñadir"];
//$_SESSION["unidadesAñadir"] = $_POST["unidadesAñadir"];

// 1. Inicializamos el carrito solo si todavía no existe en la sesión

if (!isset($_SESSION["productosEnCarrito"])) {
    $_SESSION["productosEnCarrito"] = [];
    $_SESSION["totalCompra"] = 0;
}
// codigo equivalente: 
//$_SESSION["carrito"] ??= []; // inicializa el carrito de compras como un arreglo vacío solo si aún no existe o su valor es nulo.



// 2. Solo intentamos leer el $_POST si la petición viene de un formulario POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["limpiarCarrito"])) {
        limpiarCarritoV1($_SESSION["productosEnCarrito"]);
        $_SESSION["totalCompra"] = 0;
    }

    // Verificamos que las claves existan para evitar los warnings
    if (isset($_POST["idAñadir"]) && isset($_POST["unidadesAñadir"])) {
        $_SESSION["idAñadir"] = $_POST["idAñadir"];
        $_SESSION["unidadesAñadir"] = $_POST["unidadesAñadir"];
        
    
    // Aquí iría la lógica para meterlo en "productosEnCarrito"

        // Compruebo que el producto existe en el catálogo original y que existe stock suficiente. 
        $producto = existeProductoyStock($productos, $_SESSION["idAñadir"], $_SESSION["unidadesAñadir"]);
        // var_dump($_POST["idAñadir"], $_POST["unidadesAñadir"], $producto);
        //If true quiere decir que podemos continuar para añadirlo al carrito
        if ($producto != 0 ) {

            // producto ya esta en el array de carrito?
            // comprobamos si ya esta en el carrito buscando su posicion

            $encontradoIndex = null;

            foreach($_SESSION["productosEnCarrito"] as $i => $p) {
                // Guardamos la posición exacta (ej: 0, 1, 2...)
                if ($p["id"] === $producto["id"]) {
                    $encontradoIndex = $i;
                    break;
                }
            }

            // Si $encontradoIndex no es null, significa que YA está en el carrito
            if ($encontradoIndex !== null) {
                // Actualizamos usando el índice numérico de la sesión 
                $_SESSION["productosEnCarrito"][$encontradoIndex]["cantidadEnCarrito"] += $_SESSION["unidadesAñadir"];
                $_SESSION["productosEnCarrito"][$encontradoIndex]["subtotalProducto"] += ($_SESSION["unidadesAñadir"]*$producto["precio"]);
            } else {
                // no, añadir producto al carrito
            
                // creo una copia del producto original devuelto por la funcion para no modificar el original
                $productoCarrito = $producto;
            
                // añado un nuevo par clave valor para almacenar las unidades a añadir
                $productoCarrito["cantidadEnCarrito"] =  $_SESSION["unidadesAñadir"];
                $productoCarrito["subtotalProducto"] =  ($_SESSION["unidadesAñadir"]*$producto["precio"]);
            
            
                array_push($_SESSION["productosEnCarrito"], $productoCarrito);
                // otra forma de hacerlo
                //$_SESSION["productosEnCarrito"][] = $producto;

                //print_r($_SESSION["productosEnCarrito"]);
            }
        }

        // Aqui vamos a recalcular el valor total de la compra antes de redirigir a la misma pagina de manera que no nos sume productos que no queremos
        $_SESSION["totalCompra"] = 0;
            foreach($_SESSION["productosEnCarrito"] as $productoEnCarrito) {
                $_SESSION["totalCompra"] += $productoEnCarrito["subtotalProducto"]; // tengo que utilizar subtotal porque es precio por cantidad elegida
            }
        
        // Redirección PRG para evitar duplicados al recargar 
        // Patrón POST / Redirect / GET: recargar no reenvía el formulario.
            // esta redireccion borra todos los echo previos pq?¿
        header("Location: carrito.php", true, 303);
        exit;

    }

    if (isset($_POST["cliente"])) {
        echo procesarPedido($_SESSION["productosEnCarrito"], $_SESSION["totalCompra"]);
        
    }
} 



?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h1>Carrito de la compra</h1>
    <a href="comprar.php">Ir al catalogo</a>    
    <br>
    <br>
    <table border="1" style="border-collapse: collapse;">
        <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Unidades</th>
            <th>Subtotal</th>
        </tr>

        <?php foreach ($_SESSION["productosEnCarrito"] as $p): ?>
            <tr>
                <td><?php echo $p["nombre"] ?></td>
                <td><?php echo $p["precio"] ?></td>
                <td><?php echo $p["cantidadEnCarrito"] ?></td>
                <td><?php echo $p["subtotalProducto"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table><br>
    <strong>Total: <?php echo $_SESSION["totalCompra"] ?> €</strong><br><br>

    <form action="carrito.php" method="POST"> <!-- El atributo action de un formulario HTML indica a qué URL o archivo PHP debe enviarse la petición ($_POST) cuando el usuario pulsa el botón de envío. -->
        <input type="text" name="limpiarCarrito" value="true" hidden>  
        <button type="submit">Limpiar carrito</button>
    </form>
    <br>
    <hr>
    <h3>Finaliza tu pedido: </h3>
    <form action="#" method="post">
        <label for="cliente">Nombre</label>
        <input type="text" name="cliente" id="cliente"><br><br>
        <button type="submit" name="procesarPedido" value="true">Realizar Pedido</button>
    </form><br>
    <a href="pedidos.php">Ver los pedidos</a>
</body>
</html>

