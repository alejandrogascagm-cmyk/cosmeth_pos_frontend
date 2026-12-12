<?php
// =========================================================================
// ARCHIVO: php/registrar_venta.php
// DESCRIPCIÓN: Registra la cabecera en 'ventas' y los ítems en 'detalle_venta'.
//              El trigger 'trg_actualizar_stock_venta' descuenta el stock solo.
// =========================================================================
session_start();
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$id_cliente = intval($data['id_cliente'] ?? 0);
$metodo_pago = $conn->real_escape_string($data['metodo_pago'] ?? 'Efectivo');
$items = $data['items'] ?? [];
$id_usuario = isset($_SESSION['id_usuario']) && intval($_SESSION['id_usuario']) > 0 ? intval($_SESSION['id_usuario']) : 1;

if ($id_cliente <= 0 || empty($items)) {
    echo json_encode(["status" => "error", "message" => "Seleccione un cliente y agregue productos."]);
    exit;
}

// Inicio una transacción SQL para asegurar integridad entre ventas y detalle_venta
$conn->begin_transaction();
try {
    $monto_total = 0;
    foreach ($items as $it) {
        $monto_total += floatval($it['precio_venta']) * intval($it['cantidad']);
    }

    // Genero el folio consecutivo automático (Ejemplo: VTA-0002)
    $res_next = $conn->query("SELECT COALESCE(MAX(id_venta), 0) + 1 AS sig FROM ventas");
    $sig = $res_next ? intval($res_next->fetch_assoc()['sig']) : 1;
    $folio_db = "VTA-" . str_pad($sig, 4, "0", STR_PAD_LEFT);

    // 1. Inserto la venta principal
    if (!$conn->query("INSERT INTO ventas (folio, monto_total, metodo_pago, estado, id_usuario, id_cliente) VALUES ('$folio_db', $monto_total, '$metodo_pago', 'Completada', $id_usuario, $id_cliente)")) {
        throw new Exception($conn->error);
    }
    $id_venta = $conn->insert_id;

    // 2. Inserto cada producto vendido en detalle_venta (el trigger actualiza stock_actual)
    foreach ($items as $it) {
        $id_prod = intval($it['id_producto']);
        $cant = intval($it['cantidad']);
        $precio = floatval($it['precio_venta']);
        $sub = $precio * $cant;
        if (!$conn->query("INSERT INTO detalle_venta (id_venta, id_producto, cantidad, precio_unitario, subtotal) VALUES ($id_venta, $id_prod, $cant, $precio, $sub)")) {
            throw new Exception($conn->error);
        }
    }

    $conn->commit();
    echo json_encode(["status" => "success", "message" => "Venta registrada.", "folio" => $folio_db, "monto_total" => $monto_total]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
$conn->close();
?>
