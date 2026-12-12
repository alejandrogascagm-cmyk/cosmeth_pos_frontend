<?php
// =========================================================================
// ARCHIVO: php/obtener_reportes.php
// DESCRIPCIÓN: Consulta historial de ventas filtrando por rango de fechas
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

$desde = isset($_GET['desde']) && !empty($_GET['desde']) ? $conn->real_escape_string($_GET['desde']) : '2020-01-01';
$hasta = isset($_GET['hasta']) && !empty($_GET['hasta']) ? $conn->real_escape_string($_GET['hasta']) : '2030-12-31';

$sql = "SELECT v.id_venta, v.folio, DATE_FORMAT(v.fecha_hora, '%d/%m/%Y') AS fecha_fmt, v.monto_total, v.metodo_pago, v.estado,
               CONCAT(c.nombre, ' ', c.apellido) AS cliente
        FROM ventas v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        WHERE DATE(v.fecha_hora) BETWEEN '$desde' AND '$hasta'
        ORDER BY v.id_venta ASC";

$res = $conn->query($sql);
$ventas = [];
$suma = 0;
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $ventas[] = $row;
        if ($row['estado'] === 'Completada') $suma += floatval($row['monto_total']);
    }
}

$det_res = $conn->query("SELECT COALESCE(SUM(cantidad), 0) AS unidades FROM detalle_venta");
$unidades = $det_res ? intval($det_res->fetch_assoc()['unidades']) : 0;

$bajo_res = $conn->query("SELECT COUNT(*) AS alertas FROM productos WHERE stock_actual <= stock_minimo");
$alertas = $bajo_res ? intval($bajo_res->fetch_assoc()['alertas']) : 0;

echo json_encode([
    "status" => "success",
    "ventas" => $ventas,
    "total_periodo" => $suma,
    "unidades_vendidas" => $unidades,
    "alertas_stock" => $alertas
]);
$conn->close();
?>
