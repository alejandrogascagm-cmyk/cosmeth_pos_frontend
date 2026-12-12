<?php
// =========================================================================
// ARCHIVO: php/dashboard_stats.php
// DESCRIPCIÓN: Consulta los indicadores principales para el panel Inicio
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

// 1. Sumo el total de ventas completadas y cuento los tickets
$ventas_res = $conn->query("SELECT COUNT(*) AS tickets, COALESCE(SUM(monto_total), 0) AS total FROM ventas WHERE estado = 'Completada'");
$ventas = $ventas_res ? $ventas_res->fetch_assoc() : ["tickets" => 0, "total" => 0];

// 2. Cuento cuántos productos tengo registrados en el catálogo
$prod_res = $conn->query("SELECT COUNT(*) AS total FROM productos");
$productos = $prod_res ? $prod_res->fetch_assoc()['total'] : 0;

// 3. Cuento las categorías activas
$cat_res = $conn->query("SELECT COUNT(*) AS total FROM categorias");
$categorias = $cat_res ? $cat_res->fetch_assoc()['total'] : 0;

// 4. Cuento los clientes registrados
$cli_res = $conn->query("SELECT COUNT(*) AS total FROM clientes");
$clientes = $cli_res ? $cli_res->fetch_assoc()['total'] : 0;

// 5. Detecto productos con stock bajo (stock_actual <= stock_minimo o <= 5)
$bajo_res = $conn->query("SELECT COUNT(*) AS total FROM productos WHERE stock_actual <= stock_minimo");
$stock_bajo = $bajo_res ? $bajo_res->fetch_assoc()['total'] : 0;

$bajo_cats = [];
$rb = $conn->query("SELECT c.nombre, COUNT(*) AS cant 
                    FROM productos p 
                    INNER JOIN categorias c ON p.id_categoria = c.id_categoria 
                    WHERE p.stock_actual <= p.stock_minimo 
                    GROUP BY c.nombre");
if ($rb) {
    while ($r = $rb->fetch_assoc()) {
        $bajo_cats[] = $r['nombre'] . ": " . $r['cant'];
    }
}

echo json_encode([
    "status" => "success",
    "ventas_total" => floatval($ventas['total']),
    "tickets" => intval($ventas['tickets']),
    "productos" => intval($productos),
    "categorias" => intval($categorias),
    "clientes" => intval($clientes),
    "stock_bajo" => intval($stock_bajo),
    "detalle_bajo" => !empty($bajo_cats) ? implode(", ", $bajo_cats) : "Sin alertas críticas"
]);

$conn->close();
?>
