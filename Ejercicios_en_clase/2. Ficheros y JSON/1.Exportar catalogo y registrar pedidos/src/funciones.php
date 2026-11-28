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

// funcion que mete un pedido en el JSON de pedidos
function procesarPedido(array $arrayProductosEnCarritoSesion, float $totalCompraSesion, array $pedidos) {
    
    // comprobar que se ha enviado la opcion de procesar pedido y que haya un nombre de cliente con más de 3 caracteres
    if (isset($_POST["procesarPedido"]) && isset($_POST["cliente"]) && $_POST["cliente"]) {
        
    echo "Procesandose el pedido..";
        $nuevoPedido = ["Cliente" => $_POST["cliente"], "fecha" => date("Y-m-d"), "productos" => $arrayProductosEnCarritoSesion, "importeFinal" => $totalCompraSesion];
    
        $pedidos[] = $nuevoPedido; // añade un pedido al array de pedidos

        $pedidoEnJSON = json_encode($nuevoPedido, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE); // transforma el pedido a JSON
        
        $rutaPedidosJSON = __DIR__ . "/../data/pedidos.json"; // definimos la ruta donde se va a guardar en json el array de pedidos

        if ($pedidoEnJSON === false) {
            // error de codificacion
        } else {
            $bytes = file_put_contents($rutaPedidosJSON, $pedidos, LOCK_EX); // guardamos el array, no solo el nuevo pedido, porque sobreescribe todo el fichero
            // LOCK_EX -> reduce los conflictos de escritura pero no genera una base de datos 
            
        }
    
    } else {
        return "No se ha podido procesar el pedido";
    }
}


function leerPedidos() {
    // aquí va la lógica que consigue leer todos los pedidos guardados en el pedidos.json para mostrarlos por pantalla en pedidos.php
}


/* 

LO QUE DEBERIAMOS HACER

como configuro para que el public se pueda acceder desde fuera 
y el resto de carpetas que solo se pueda acceder desde el propio servidor */