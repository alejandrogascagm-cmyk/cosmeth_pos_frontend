<?php
// =========================================================================
// ARCHIVO: php/obtener_productos.php
// DESCRIPCIÓN: Lista todos los productos de MySQL para React JS e Inventario
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

// Consulto los productos uniendo el nombre de su categoría
$sql = "SELECT p.id_producto, p.codigo_barras, p.nombre, p.descripcion, p.precio_costo, p.precio_venta, 
               p.stock_actual, p.stock_minimo, p.id_categoria, COALESCE(c.nombre, 'General') AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
        ORDER BY p.id_producto ASC";

$res = $conn->query($sql);
$productos = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $productos[] = $row;
    }
}

// También envío las categorías disponibles para los formularios
$cats = [];
$rc = $conn->query("SELECT id_categoria, nombre FROM categorias ORDER BY id_categoria ASC");
if ($rc) {
    while ($c = $rc->fetch_assoc()) {
        $cats[] = $c;
    }
}

echo json_encode([
    "status" => "success",
    "productos" => $productos,
    "categorias" => $cats
]);

$conn->close();
?>
