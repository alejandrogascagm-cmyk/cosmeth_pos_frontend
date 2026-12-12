<?php
// =========================================================================
// ARCHIVO: php/eliminar_producto.php
// DESCRIPCIÓN: Elimina un producto por su id_producto en la tabla productos
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);
$id_producto = isset($data['id_producto']) ? intval($data['id_producto']) : 0;

if ($id_producto > 0) {
    if ($conn->query("DELETE FROM productos WHERE id_producto = $id_producto") === TRUE) {
        echo json_encode(["status" => "success", "message" => "Producto eliminado correctamente."]);
    } else {
        echo json_encode(["status" => "error", "message" => "No se puede eliminar (tiene ventas asociadas): " . $conn->error]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID de producto no válido."]);
}
$conn->close();
?>
