<?php
// =========================================================================
// ARCHIVO: php/inventario_movimiento.php
// DESCRIPCIÓN: Registra entradas y salidas manuales de mercancía en stock
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$id_producto = isset($data['id_producto']) ? intval($data['id_producto']) : 0;
$codigo = isset($data['codigo']) ? $conn->real_escape_string(trim($data['codigo'])) : '';
$tipo = isset($data['tipo']) ? $data['tipo'] : 'entrada';
$cantidad = isset($data['cantidad']) ? intval($data['cantidad']) : 0;

if ($cantidad <= 0) {
    echo json_encode(["status" => "error", "message" => "La cantidad debe ser mayor a cero."]);
    exit;
}

$where = $id_producto > 0 ? "id_producto = $id_producto" : "codigo_barras = '$codigo'";
$check = $conn->query("SELECT id_producto, stock_actual FROM productos WHERE $where LIMIT 1");
if (!$check || $check->num_rows === 0) {
    echo json_encode(["status" => "error", "message" => "Producto no encontrado en MySQL."]);
    exit;
}

$row = $check->fetch_assoc();
// Calculo el nuevo stock evitando valores negativos en salidas
$nuevo_stock = ($tipo === 'entrada')
    ? intval($row['stock_actual']) + $cantidad
    : max(0, intval($row['stock_actual']) - $cantidad);

if ($conn->query("UPDATE productos SET stock_actual = $nuevo_stock WHERE id_producto = " . intval($row['id_producto'])) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Inventario actualizado correctamente.", "nuevo_stock" => $nuevo_stock]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}
$conn->close();
?>
