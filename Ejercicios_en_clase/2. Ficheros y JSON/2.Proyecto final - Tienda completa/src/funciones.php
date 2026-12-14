<?php

// En esta página se realizan las funciones encargadas de la validación, los cálculos y las búsquedas.

// Validar id, cantidad, stock y opciones de entrega.
// Mostrar importes con dos decimales.
// No interpretar HTML escrito en campos de texto.
// Permitir vaciar carrito y seguir navegando.
// Gestionar errores sin perder toda la página.
// actualiza la lista de productos en el carrito


function validarCamposAñadirProducto(array $productosCatalogo, array $datosUsuario) {
    /* 
    Recibe:
        - El array de productos en el catálogo 
        - Los datos proporcionados por el usuario mediante el formulario
            para validarlos de manera que sabemos si son correctos para su posterior tratamiento 
    
    Devuelve: 
        - Si todo esta correcto true
        - Si existe algún error -> devuelve el error ó errores en formato array
    - El array asociativo $resultado en el que podemos comprobar el resultado de la validación
    
    */
    
    /* array que nos permite comprobar la validación 
        -> si es correcto -> el valor de la clave cambia a true */

    $resultado = [
            "idValido" => false, // existe el id de productos en el array de catalogo
            "stockValido" => false, // hay stock suficiente para la cantidad del producto que se quiere comprar
            "cantidadValida" => false,
            "opcionEntregaValida" => false, // la opción enviada está dentro de las permitidas => $opcionesEntregaPermitidas
            "errores" => []
            ];

    /* VALIDACIÓN DEL ID 
    
    Es válido cuando:
        - Existe un producto en el array de catalogo que tiene el mismo id (de tipo int)
    Si no es válido: 
        - Añado el error

    */
    
    $producto = buscarProductoPorId($productosCatalogo, $datosUsuario["id"]);

    if ($producto !== null && $producto["id"] === $datosUsuario["id"]) {
        $resultado["idValido"] = true;
    } else {
        $resultado["errores"][] = "El ID seleccionado no es válido, seleccione otro por favor";
    }
    

    /* VALIDACIÓN DE CANTIDAD Y STOCK
        
        La cantidad es válida cuando:
            - Es un numero mayor que cero (> 0)
            - No es un numero negativo (> 0)
            - Es un int -> is_int()

            - Es menor que el stock ($cantidad >= $stock)
        
            Si la cantidad es válida:
                -> se actualiza el stock del producto a vender ($stockDelProducto = $stock - $cantidad)
                -> cantidadValida cambia a true
    */
    $cantidad = $datosUsuario["cantidad"];
    $stock = stockDeProducto($productosCatalogo, $datosUsuario["id"]);

    
    if ($cantidad > 0 && is_int($cantidad) && $cantidad <= $stock) {
        $resultado["cantidadValida"] = true;
        $resultado["stockValido"] = true;
        $producto["stock"] = $stock - $cantidad;
    } else {
        $resultado["errores"][] = "La cantidad debe ser mayor que cero y estar dentro del stock disponible";
    }

    /* VALIDACIÓN OPCION DE ENTREGA
        
        La opción de entrega es válida cuando:
            - Es uno de los valores dentro del array 
        
            Si la opción de entrega es válida:
                -> actualizo a true $resultado["opcionEntregaValida"]
            Si no: 
                -> Añado el error
    */

    // las opciones permitidas de entrega -> normal (+ 3€) | urgente (+7€)
    $opcionesEntregaPermitidas = ["normal", "urgente"]; 

    if (in_array($datosUsuario["entrega"], $opcionesEntregaPermitidas, true)) {
        $resultado["opcionEntregaValida"] = true;
    } else {
        $resultado["errores"][] = "La opción de entrega seleccionada no es válida, seleccione otra por favor";
    }

    // COMPROBACIÓN FINAL
    if ($resultado["idValido"] === true 
            && $resultado["stockValido"] === true
            && $resultado["cantidadValida"] === true
            && $resultado["opcionEntregaValida"] === true
            && empty($resultado["errores"])
        ) {
            // todo está correcto devolvemos true como indicación de que los campos se han validado correctamente
            return true;
        } else {
            // si la validación no se cumple devolvemos los errores para poder mostrarlos por pantalla
            return $resultado["errores"];
        }
}

function validarPedido(array $productosCatalogo, array $carrito, array $datosPedido) {
    /*
    
    Función que valida los datos del pedido y los productos actualmente en el carrito.
    - Recibe:
        -> array de productos del catalogo
        -> array de sesión de productos en carrito
        -> los datos del pedido
    - Devuelve true si todo es correcto o un array de mensajes de error.
    
    */
    $errores = [];

    // comprobación de que el carrito no esté vacío.
    if (empty($carrito)) {
        $errores[] = "El carrito está vacío.";
    }

    // comprobación de que el nombre del cliente sea válido (no vacío y con longitud mínima, por ejemplo >= 3 caracteres).
    $cliente = trim((string) ($datosPedido["cliente"] ?? ""));
    if (mb_strlen($cliente) < 3) {
        $errores[] = "El nombre del cliente debe tener al menos 3 caracteres.";
    }

    // comprobación de que el método de entrega (normal / urgente) y la forma de pago (tarjeta / transferencia) sean opciones válidas.
    $opcionesEntrega = ["normal", "urgente"];
    $entrega = (string) ($datosPedido["entrega"] ?? "");
    if (!in_array($entrega, $opcionesEntrega, true)) {
        $errores[] = "La opción de entrega seleccionada no es válida.";
    }

    $opcionesPago = ["tarjeta", "transferencia"];
    $pago = (string) ($datosPedido["pago"] ?? "");
    if (!in_array($pago, $opcionesPago, true)) {
        $errores[] = "La forma de pago seleccionada no es válida.";
    }

    // Reutilizo funciones auxiliares existentes para revisar stock de los productos del carrito
    /* buscarProductoPorId() y stockDeProducto() 
    para verificar que los productos que hay en el carrito siguen existiendo y no superan el stock disponible.*/
    foreach ($carrito as $item) {
        $id = (int) ($item["id"] ?? 0);
        $unidades = (int) ($item["cantidadEnCarrito"] ?? 0);
        $producto = buscarProductoPorId($productosCatalogo, $id);
        $stockDisponible = stockDeProducto($productosCatalogo, $id);

        if ($producto === null || $stockDisponible === null) {
            $errores[] = "Uno de los productos del carrito ya no está disponible.";
            break;
        }

        if ($unidades <= 0 || $unidades > $stockDisponible) {
            $errores[] = "La cantidad en el carrito supera el stock disponible para '{$producto["nombre"]}'.";
        }
    }

    return empty($errores) ? true : $errores;
}


function stockDeProducto(array $productosCatalogo, int $id) {
    /* 
    Recibe:
        - El array de productos en el catálogo 
        - El id del producto a buscar el stock
    
    Devuelve: 
        - Si todo esta correcto devuelve:
            -> La cantidad en stock del producto
        - Si existe algún error -> devuelve null
    */

    foreach($productosCatalogo as $p) {
        if ($p["id"] === $id) {
            return $p["stock"];
        } 
    }
    return null;
}


function buscarProductoPorId(array $catalogo, int $id): ?array {
    foreach ($catalogo as $producto) {
        if ($producto["id"] === $id) {
            return $producto; // Lo encontró, devuelve sus datos
        }
    }
    return null; // Recorrió todo y no existe
}


function añadirStock(array $productosCatalogo, int $idProducto, int $stockAñadir) {
    $producto = buscarProductoPorId($productosCatalogo, $idProducto);

    if ($producto !== null) {

    } else {return null;}

}


// Calcular importes y aplicar el descuento según reglas
function procesarCalculosPedido(array $productosCatalogo, array $datosUsuario, array $arrayProductosEnCarritoSesion) {
    /* 
    Recibe:
        - Los productos del catálogo (array)
        - Los datos del usuario (array asociativo)
        - El array de productos en carrito (variable de sesión)
    
    Devuelve: 
        - Si es todo correcto -> devuelve true y los calculos en un array asociativo
        - Si hay error -> devuelve false y el error 
    
    */
    
    $validacion = validarPedido($productosCatalogo, $arrayProductosEnCarritoSesion, $datosUsuario);
    
    // Si errores es un array entonces es que hubo uno o más errores al validar los campos
    // por lo que no queremos procesar la info (ya se estarán mostrando los errores correspondientes)
    // si no es un array -> procedemos a hacer los cálculos
    if (!is_array($validacion)) {
        // Subtotal de productos se calcula usando la variable de productos en carrito de la sesión
        // $subtotal += por cada producto -> cantidad * precio
        $subtotal = 0;
        foreach ($arrayProductosEnCarritoSesion as $p) {
            $subtotal += $p["cantidadEnCarrito"]*$p["precio"];
        }

        // Descuento del 10% si subtotal >= 100 € (aplicado solo al subtotal de productos)
        $descuento = 0;
        if ($subtotal >= 100) {
            $descuento = $subtotal * 0.10;
        }

        $subtotalConDescuento = $subtotal - $descuento;

        // Determinar coste de envío según la elección
        $costeEnvio = ($datosUsuario['entrega'] === 'urgente') ? 7.00 : 3.00;

        // Extra: Envío gratuito si el subtotal tras descuento alcanza los 90 €
        if ($subtotalConDescuento >= 90) {
            $costeEnvio = 0.00;
            $envioGratis = true;
        }

        // Coste del envoltorio para regalo
        $costeRegalo = 0;
        if ($datosUsuario['regalo']) {
            $costeRegalo = 2.00;
        }

        // Importe Total: Subtotal - Descuento + Envío + Regalo
        $total = $subtotalConDescuento + $costeEnvio + $costeRegalo;

        return ["todoOK" => true, 
                "subtotal" => $subtotal,
                "total" => $total,
                "descuento" => $descuento,
                "subtotalConDescuento" => $subtotalConDescuento,
                "costeEnvio" => $costeEnvio,
                "activadoEnvioGratis" => $subtotalConDescuento >= 90,
                "costeRegalo" => $costeRegalo
            ];
    } else {
        $validacion[] = "Error al hacer los cálculos de tu pedido";

        return ["todoOK" => false, 
                "errores" => $validacion];
    }

}


// Formatea un importe numérico con dos decimales y símbolo de euro.
function formatearImporte(float|int $importe): string {
    return number_format( $importe, 2, ",", ".") . " €";
}


// Escapa un valor para mostrarlo en HTML sin que se interpreten etiquetas o scripts.
function escaparHTML(mixed $valor) {
    return htmlspecialchars(($valor ?? ""), ENT_QUOTES, "UTF-8");
}


// Recalcula el importe total de los productos actualmente en el carrito.
function calcularTotalCarrito(array $carrito): float {
    $total = 0.0;

    foreach ($carrito as $item) {
        $precio = ($item["precio"] ?? 0);
        $unidades = ($item["cantidadEnCarrito"] ?? 0);
        $total += $precio * $unidades;
    }

    return round($total, 2);
}


/*
- Valida y añade o acumula un producto en el carrito de sesión.
- Devuelve ["ok" => bool, "mensaje" => string, "errores" => array].
*/
function añadirProductoAlCarrito(array $catalogo, array &$carrito, int $idProducto, int $cantidad): array {
    $datosEntrada = [
        "id" => $idProducto,
        "cantidad" => $cantidad,
        "entrega" => "normal", // Se valida aquí id y cantidad/stock; la entrega se elige en el pedido
    ];

    $validacion = validarCamposAñadirProducto($catalogo, $datosEntrada);
    if (is_array($validacion)) {
        return [
            "ok" => false,
            "mensaje" => "No se pudo añadir el producto al carrito.",
            "errores" => $validacion,
        ];
    }

    $producto = buscarProductoPorId($catalogo, $idProducto);
    $stockDisponible = (int) ($producto["stock"] ?? 0);

    $indiceExistente = null;
    foreach ($carrito as $i => $item) {
        if (($item["id"] ?? 0) === $idProducto) {
            $indiceExistente = $i;
            break;
        }
    }

    $unidadesActuales = $indiceExistente !== null ? ($carrito[$indiceExistente]["cantidadEnCarrito"] ?? 0) : 0;
    $nuevaCantidad = $unidadesActuales + $cantidad;

    if ($nuevaCantidad > $stockDisponible) {
        return [
            "ok" => false,
            "mensaje" => "No puedes superar el stock disponible ({$stockDisponible} uds.) de '{$producto["nombre"]}'.",
            "errores" => ["Stock insuficiente sumando lo que ya tienes en el carrito."],
        ];
    }

    if ($indiceExistente !== null) {
        $carrito[$indiceExistente]["cantidadEnCarrito"] = $nuevaCantidad;
        $carrito[$indiceExistente]["subtotalProducto"] = round($nuevaCantidad * $producto["precio"], 2);
    } else {
        $nuevoItem = $producto;
        $nuevoItem["cantidadEnCarrito"] = $cantidad;
        $nuevoItem["subtotalProducto"] = round($cantidad * $producto["precio"], 2);
        $carrito[] = $nuevoItem;
    }

    return [
        "ok" => true,
        "mensaje" => "Producto añadido al carrito.",
        "errores" => [],
    ];
}


// Genera un bloque HTML con los errores escapados sin interrumpir la página.
function renderizarErroresHTML(array $errores): string {
    if (empty($errores)) {
        return "";
    }

    $html = "<div style='border: 1px solid #c00; padding: 8px; margin: 10px 0;'>";
    $html .= "<strong>Revisa lo siguiente:</strong><ul>";
    foreach ($errores as $error) {
        $html .= "<li>" . escaparHTML($error) . "</li>";
    }
    $html .= "</ul></div>";

    return $html;
}


function limpiarCarritoV1(array &$arrayCarrito) { // el & pasa la variable por referencia y modifica la variable original
    //unset($_SESSION[$arrayCarrito]); // borra unicamente esta variable de sesion pero está mal porque pide como parametro un texto no puede ser array
    $arrayCarrito = [];
}

/*
function limpiarCarritoV2(string $nombreClave) {
    // Si existe la variable dentro de $_SESSION, la borramos
    if (isset($_SESSION[$nombreClave])) {
        unset($_SESSION[$nombreClave]);
    }
}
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

            $cliente = htmlspecialchars((string) ($p["cliente"] ?? "-"), ENT_QUOTES, "UTF-8");
            $fecha = htmlspecialchars($p["fecha"]) ?? "-";
            $montoTotal = number_format((float) ($p["importeFinal"] ?? 0), 2, ",", ".") . " €";
            $productosMostrar = "";

            $infoPedidosHTML .= "<td>" . $cliente . "</td>";
            $infoPedidosHTML .= "<td>" . $fecha . "</td>";

            foreach ($p["productos"] as $producto) {
                $productosMostrar .= htmlspecialchars($producto["nombre"]) . " | ";
            }

            $infoPedidosHTML .= "<td>" . $productosMostrar . "</td>";

            $infoPedidosHTML .= "<td>" . $montoTotal . "</td>";
        }

        $infoPedidosHTML .= "</tr></table>";

        return $infoPedidosHTML;
    }
    
}


// funcion que mete un pedido en el JSON de pedidos y si hay error devuelve el error
function procesarPedido(array $arrayProductosEnCarritoSesion, float $totalCompraSesion, array $desglose = []) {
    
    // comprobar que se ha enviado la opcion de procesar pedido 
    if (isset($_POST["procesarPedido"]) && isset($_POST["cliente"])) {

        // leer los pedidos ya existentes en pedidos.json 
        $lectura = leerPedidos();
        $pedidos = $lectura !== "Error de lectura" ? $lectura : [];

        $subtotal = $desglose["subtotal"] ?? $totalCompraSesion;
        $descuento = $desglose["descuento"] ?? 0.0;
        $costeEnvio = $desglose["costeEnvio"] ?? 0.0;
        $costeRegalo = $desglose["costeRegalo"] ?? 0.0;

        //echo "Procesandose el pedido..";
        $nuevoPedido = [
            "cliente" => $_POST["cliente"],
            "fecha" => date("Y-m-d"),
            "entrega" => $desglose["entrega"] ?? ($_POST["entrega"] ?? "normal"),
            "pago" => $desglose["pago"] ?? ($_POST["pago"] ?? "tarjeta"),
            "regalo" => !empty($desglose["regalo"]) || isset($_POST["regalo"]),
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
