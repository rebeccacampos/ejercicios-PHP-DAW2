<?php

// en este ejercicio vamos a cambiar el trabajar en vez de asi con los mismos datos pero en formato JSON

$productos = [
    ["id" => 1, "nombre" => "auriculares", "precio" => 45.5, "stock" => 6],
    ["id" => 2, "nombre" => "teclado", "precio" => 200, "stock" => 2],
    ["id" => 3, "nombre" => "ratón", "precio" => 30.20, "stock" => 1],
    ["id" => 4, "nombre" => "pantalla", "precio" => 120, "stock" => 5],
    ["id" => 5, "nombre" => "pendrive", "precio" => 20, "stock" => 2]
];

$pedidos = [];


$json = json_encode($productos, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$ruta = __DIR__ . "/../data/catalogo.json";

if ($json === false) {
    // error de codificacion
} else {
    $bytes = file_put_contents($ruta, $json, LOCK_EX); // LOCK_EX -> reduce los conflictos de escritura pero no genera una base de datos 
    
    /*
    La variable $bytes contiene el resultado de la escritura en el archivo:
        Si todo ha ido bien: devuelve un número entero (int) con la cantidad de bytes que se han escrito realmente en el fichero $ruta (por ejemplo, 248). Si $json está vacío (""), devolverá 0.
        Si ha habido un error: devuelve false (por ejemplo, si la carpeta no existe, no hay permisos de escritura o no se puede bloquear el archivo).
    */
}



/*

Ejercicio 13 · Exportar catálogo
•  Reutiliza tu catálogo como array de productos.
•  Conviértelo a JSON legible.
•  Guárdalo en datos/catalogo.json.
•  Léelo de nuevo desde PHP.
•  Muestra una tabla HTML a partir de los datos leídos

Ejercicio 14 · Registrar pedidos
•  Al confirmar una compra válida, crea un registro del pedido.
•  Incluye nombre, fecha, productos e importe final.
•  Guarda registros en JSON fuera de public/.
•  Muestra una página de consulta de pedidos.
•  Si faltan datos o falla el archivo, muestra un error controlado

*/