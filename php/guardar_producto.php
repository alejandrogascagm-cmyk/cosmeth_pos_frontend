<?php
// =========================================================================
// ARCHIVO: php/guardar_producto.php
// AUTOR: Gerson Alejandro Gasca Martínez
// DESCRIPCIÓN: Inserta un producto nuevo o actualiza uno existente en MySQL
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

require_once "db.php";

// Leo el JSON enviado desde el formulario de productos.html
$data = json_decode(file_get_contents("php://input"), true);

if (!empty($data['codigo']) && !empty($data['nombre']) && isset($data['precio'])) {
    
    // Limpio y valido cada dato antes de armar la consulta SQL
    $codigo = $conn->real_escape_string(trim($data['codigo']));
    $nombre = $conn->real_escape_string(trim($data['nombre']));
    $precio = floatval($data['precio']);
    $stock = isset($data['stock']) ? intval($data['stock']) : 0;
    $stock_minimo = isset($data['stock_minimo']) ? intval($data['stock_minimo']) : 5;
    $id_producto = isset($data['id_producto']) ? intval($data['id_producto']) : 0;
    $id_categoria = isset($data['id_categoria']) && intval($data['id_categoria']) > 0 ? intval($data['id_categoria']) : 1;

    // Caso 1: Si viene id_producto > 0, estoy editando un registro existente
    if ($id_producto > 0) {
        $sql = "UPDATE productos 
                SET codigo_barras = '$codigo', nombre = '$nombre', precio_venta = $precio, 
                    stock_actual = $stock, stock_minimo = $stock_minimo, id_categoria = $id_categoria 
                WHERE id_producto = $id_producto";
    } else {
        // Caso 2: Verifico si el código de barras ya existe para no duplicar registros
        $check = $conn->query("SELECT id_producto FROM productos WHERE codigo_barras = '$codigo'");
        
        if ($check && $check->num_rows > 0) {
            $sql = "UPDATE productos 
                    SET nombre = '$nombre', precio_venta = $precio, stock_actual = $stock 
                    WHERE codigo_barras = '$codigo'";
        } else {
            // Caso 3: Es un código de barras nuevo, realizo el INSERT en MySQL
            $sql = "INSERT INTO productos (codigo_barras, nombre, precio_venta, stock_actual, stock_minimo, id_categoria) 
                    VALUES ('$codigo', '$nombre', $precio, $stock, $stock_minimo, $id_categoria)";
        }
    }

    if ($conn->query($sql) === TRUE) {
        echo json_encode([
            "status" => "success",
            "message" => "Producto guardado o actualizado correctamente."
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "message" => "Error al guardar: " . $conn->error
        ]);
    }

} else {
    echo json_encode([
        "status" => "error",
        "message" => "Campos obligatorios incompletos."
    ]);
}

$conn->close();
?>
