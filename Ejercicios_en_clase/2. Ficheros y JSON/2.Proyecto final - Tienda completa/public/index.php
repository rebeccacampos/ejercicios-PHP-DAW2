<?php
// Esta página gestiona el listado y filtros GET

// Inicia la sesión solo si aún no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carga el catálogo de productos y las funciones auxiliares
require_once __DIR__ . "/../src/catalogo.php";
require_once __DIR__ . "/../src/funciones.php";

// Copia el catálogo base y recoge el texto de búsqueda sin espacios sobrantes
$catalogo = $productos ?? [];
$busqueda = trim($_GET["buscar"] ?? "");

// Si el usuario escribió un filtro, filtra los productos por nombre sin distinguir mayúsculas/minúsculas
if ($busqueda !== "") {
    $filtrados = [];
    foreach ($catalogo as $p) {
        $nombre = (string) ($p["nombre"] ?? "");
        // mb_stripos devuelve la posición si encuentra la subcadena o false si no está
        if (mb_stripos($nombre, $busqueda) !== false) {
            $filtrados[] = $p;
        }
    }

    // Sustituye el listado mostrado por los resultados filtrados
    $catalogo = $filtrados;
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de la tienda</title>
    <link rel="stylesheet" href="../style/style.css">
</head>

<body>
    <h1>Catálogo de la tienda</h1>
    <a href="carrito.php">Ir al carrito</a> |
    <a href="pedidos.php">Ver los pedidos</a>
    <br><br>

    <!-- Formulario GET para filtrar el catálogo y mantener el valor buscado -->
    <form action="index.php" method="GET">
        <label for="buscar">Buscar producto:</label>
        <input type="text" id="buscar" name="buscar" value="<?= escaparHTML($busqueda) ?>">
        <button type="submit">Filtrar</button>
        <?php if ($busqueda !== ""): ?>
            <a href="index.php">Limpiar filtro</a>
        <?php endif; ?>
    </form>
    <br>

    <?php if (empty($catalogo)): ?>
        <p>No hay productos que coincidan con la búsqueda.</p>
    <?php else: ?>
        <table border="1" style="border-collapse: collapse;">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Comprar</th>
            </tr>

            <!-- Recorre los productos y envía id y unidades a accion.php -->
            <?php foreach ($catalogo as $p): ?>
                <tr>
                    <td><?= escaparHTML($p["id"]) ?></td>
                    <td><?= escaparHTML($p["nombre"]) ?></td>
                    <td><?= formatearImporte($p["precio"]) ?></td>
                    <td><?= escaparHTML($p["stock"]) ?></td>
                    <td>
                        <form action="accion.php" method="post">
                            <input type="hidden" name="idAñadir" value="<?= escaparHTML($p["id"]) ?>">
                            <input name="unidadesAñadir" type="number" min="1" max="<?= escaparHTML($p["stock"]) ?>" value="1" required>
                            <button type="submit">Añadir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</body>

</html>