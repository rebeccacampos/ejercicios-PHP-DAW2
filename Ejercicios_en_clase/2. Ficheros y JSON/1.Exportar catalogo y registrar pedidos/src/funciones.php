<?php

// actualiza la lista de productos en el carrito
function existeProductoyStock(array $productosCatalogo, int $id, int $cantidadComprar) {
    // Compruebo que el producto existe y que existe stock suficiente. 
    foreach($productosCatalogo as $p) {
        if ($p["id"] === $id && $p["stock"] >= $cantidadComprar) {
            return $p; // encuentra el producto, devuelve sus datos
        } 
    }

    return 0; // recorrió todo y no existe el producto con stock suficiente 
}


/*
 * Busca un producto por su ID en el catálogo.
 * Devuelve el array del producto si existe, o null si no existe.
 */
function buscarProductoPorId(array $catalogo, int $id): ?array {
    foreach ($catalogo as $producto) {
        if ($producto["id"] === $id) {
            return $producto; // Lo encontró, devuelve sus datos
        }
    }
    return null; // Recorrió todo y no existe
}


function actualizarProducto($productosArray, $id, $valorActualizar, $nuevoValor) {
    $producto = buscarProductoPorId($productosArray, $id);
    if ($producto != null) {
        $producto[$valorActualizar] = $nuevoValor;
    }
}

function limpiarCarritoV1(array &$arrayCarrito) { // el & pasa la variable por referencia y modifica la variable original
    //unset($_SESSION[$arrayCarrito]); // borra unicamente esta variable de sesion pero está mal porque pide como parametro un texto no puede ser array
    $arrayCarrito = [];
}

function limpiarCarritoV2(string $nombreClave) {
    // Si existe la variable dentro de $_SESSION, la borramos
    if (isset($_SESSION[$nombreClave])) {
        unset($_SESSION[$nombreClave]);
    }
}

/*

Funciones y Métodos para Limpiar el Carrito / Sesión

unset($_SESSION["carrito"])   
    Qué hace: Borra únicamente la variable o clave indicada del array de sesión (en este caso, vacía el carrito).
    Cuándo usarlo: Para vaciar la compra del usuario manteniendo el resto de datos de la sesión intactos.   
session_unset()  
    Qué hace: Vacía y borra todas las variables que hay dentro de $_SESSION a la vez.
    Cuándo usarlo: Cuando quieres limpiar todo el almacenamiento temporal del usuario sin destruir la sesión por completo.   
session_destroy()   
    Qué hace: Destruye por completo la sesión actual en el servidor y borra su identificación.   
    Cuándo usarlo: Al cerrar sesión (Log out).   


*/


// función que devuelve los datos de pedidos.json y los devuelve en formato array

function leerPedidos() {
    $rutaCatalogo =  __DIR__ . "/../data/pedidos.json";
    $datosJSON = file_get_contents($rutaCatalogo);
    /*

    Lee el contenido completo de un archivo (o de una ruta/URL) 
    y lo devuelve como una cadena de texto (string) en una sola llamada. 

    Si ocurre un error (por ejemplo, el archivo no existe o no hay permisos de lectura), 
    devuelve false.

    */

    if ($datosJSON === false) {
        // Si es false es que hubo error de lectura
        return "Error de lectura";
    } else {
        return $datosPHP = json_decode($datosJSON, true);
    }

}


// Función que lee todos los pedidos guardados en el pedidos.json
// devuelve el código html para poder imprimirlo por pantalla en pedidos.php

function mostrarPedidos() {
    $pedidos = leerPedidos();
    if (empty($pedidos)) {
        return "<p>Todavía no hay pedidos registrados</p>";
    } else {
        $infoPedidosHTML = "<table border='1'>";
        $infoPedidosHTML .= "<tr>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Productos</th>
                                <th>Importe total del pedido</th>
                            </tr>";
        
        foreach($pedidos as $p) {
            $infoPedidosHTML .= "<tr>";

            $cliente = htmlspecialchars($p["cliente"]) ?? "-";
            $fecha = htmlspecialchars($p["fecha"]) ?? "-";
            $montoTotal = htmlspecialchars($p["importeFinal"]) ?? "-";
            $productosMostrar = "";

            $infoPedidosHTML .= "<td>" . $cliente . "</td>";
            $infoPedidosHTML .= "<td>" . $fecha . "</td>";

            foreach ($p["productos"] as $producto) {
                $productosMostrar .= $producto["nombre"] . " | ";
            }

            $infoPedidosHTML .= "<td>" . $productosMostrar . "</td>";

            $infoPedidosHTML .= "<td>" . $montoTotal . "</td>";
        }

        $infoPedidosHTML .= "</tr></table>";

        return $infoPedidosHTML;
    }
    
}


// funcion que mete un pedido en el JSON de pedidos y si hay error devuelve el error

function procesarPedido(array $arrayProductosEnCarritoSesion, float $totalCompraSesion) {
    
    // comprobar que se ha enviado la opcion de procesar pedido 
    if (isset($_POST["procesarPedido"]) && isset($_POST["cliente"])) {

        // leer los pedidos ya existentes en pedidos.json 
        $lectura = leerPedidos();
        $pedidos = $lectura !== "Error de lectura" ? $lectura : [];
        //echo "Procesandose el pedido..";
        $nuevoPedido = ["cliente" => $_POST["cliente"], 
                        "fecha" => date("Y-m-d"), 
                        "productos" => $arrayProductosEnCarritoSesion, 
                        "importeFinal" => $totalCompraSesion];
    
        $pedidos[] = $nuevoPedido; // añade un pedido al array de pedidos

        $pedidosEnJSON = json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); // transforma el pedido a JSON
        
        $rutaPedidosJSON = __DIR__ . "/../data/pedidos.json"; // definimos la ruta donde se va a guardar en json el array de pedidos

        if ($pedidosEnJSON === false) {
            // error de codificacion
            echo "Error de codificación";
        } else {
            $bytes = file_put_contents($rutaPedidosJSON, $pedidosEnJSON, LOCK_EX); // guardamos el array, no solo el nuevo pedido, porque sobreescribe todo el fichero
            // LOCK_EX -> reduce los conflictos de escritura pero no genera una base de datos 
            
            header("Location: pedidos.php", true, 303);
            exit;
        }
    
    } else {
        return "No se ha podido procesar el pedido";
    }
}


/* 

LO QUE DEBERIAMOS HACER

como configuro para que el public se pueda acceder desde fuera 
y el resto de carpetas que solo se pueda acceder desde el propio servidor */

/*
function leerPedidos(string $rutaPedidosJSON): array
{
    if (!file_exists($rutaPedidosJSON)) {
        return [
            "ok" => true,
            "pedidos" => [],
            "error" => null,
        ];
    }

    $contenido = file_get_contents($rutaPedidosJSON);
    if ($contenido === false) {
        return [
            "ok" => false,
            "pedidos" => [],
            "error" => "No se ha podido leer el archivo de pedidos.",
        ];
    }

    if (trim($contenido) === "") {
        return [
            "ok" => true,
            "pedidos" => [],
            "error" => null,
        ];
    }

    $datos = json_decode($contenido, true);
    if (json_last_error() !== JSON_ERROR_NONE || !is_array($datos)) {
        return [
            "ok" => false,
            "pedidos" => [],
            "error" => "El archivo de pedidos contiene un JSON no válido.",
        ];
    }

    return [
        "ok" => true,
        "pedidos" => $datos,
        "error" => null,
    ];
}

function procesarPedido(array $arrayProductosEnCarritoSesion, float $totalCompraSesion, string $rutaPedidosJSON): array
{
    $nombreCliente = isset($_POST["cliente"]) ? trim($_POST["cliente"]) : "";

    if (mb_strlen($nombreCliente) < 3) {
        return [
            "ok" => false,
            "error" => "Introduce un nombre de cliente válido (al menos 3 caracteres).",
        ];
    }

    if (empty($arrayProductosEnCarritoSesion) || $totalCompraSesion <= 0) {
        return [
            "ok" => false,
            "error" => "No puedes realizar un pedido con el carrito vacío.",
        ];
    }

    $lectura = leerPedidos($rutaPedidosJSON);
    if (!$lectura["ok"]) {
        return [
            "ok" => false,
            "error" => $lectura["error"],
        ];
    }

    $pedidos = $lectura["pedidos"];

    // Guardamos solo los datos esenciales de cada producto en el pedido
    $productosPedido = [];
    foreach ($arrayProductosEnCarritoSesion as $p) {
        $productosPedido[] = [
            "id" => $p["id"],
            "nombre" => $p["nombre"],
            "precio" => $p["precio"],
            "unidades" => $p["cantidadEnCarrito"],
            "subtotal" => $p["subtotalProducto"],
        ];
    }

    $nuevoPedido = [
        "id" => uniqid("ped_"),
        "cliente" => $nombreCliente,
        "fecha" => date("Y-m-d H:i:s"),
        "productos" => $productosPedido,
        "importeFinal" => round($totalCompraSesion, 2),
    ];

    $pedidos[] = $nuevoPedido;

    $jsonPedidos = json_encode($pedidos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    if ($jsonPedidos === false) {
        return [
            "ok" => false,
            "error" => "Error al codificar los pedidos en formato JSON.",
        ];
    }

    $carpetaData = dirname($rutaPedidosJSON);
    if (!is_dir($carpetaData) || !is_writable($carpetaData)) {
        return [
            "ok" => false,
            "error" => "La carpeta de datos no existe o no tiene permisos de escritura.",
        ];
    }

    $bytes = file_put_contents($rutaPedidosJSON, $jsonPedidos, LOCK_EX);
    if ($bytes === false) {
        return [
            "ok" => false,
            "error" => "No se ha podido guardar el pedido en el archivo JSON.",
        ];
    }

    return [
        "ok" => true,
        "mensaje" => "Pedido registrado correctamente para " . $nombreCliente . ".",
        "pedido" => $nuevoPedido,
    ];
}

*/