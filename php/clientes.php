<?php
// =========================================================================
// ARCHIVO: php/clientes.php
// DESCRIPCIÓN: Consulta, registra y actualiza clientes en la tabla 'clientes'
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

// Si la petición es GET, devuelvo el listado completo de clientes
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("SELECT id_cliente, cedula_nit, nombre, apellido, email, telefono, direccion FROM clientes ORDER BY id_cliente ASC");
    $clientes = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) $clientes[] = $row;
    }
    echo json_encode(["status" => "success", "clientes" => $clientes]);
    $conn->close();
    exit;
}

// Si la petición es POST, guardo o actualizo un cliente
$data = json_decode(file_get_contents("php://input"), true);
$id_cliente = intval($data['id_cliente'] ?? 0);
$cedula = $conn->real_escape_string(trim($data['cedula_nit'] ?? ''));
$nombre = $conn->real_escape_string(trim($data['nombre'] ?? ''));
$apellido = $conn->real_escape_string(trim($data['apellido'] ?? ''));
$telefono = $conn->real_escape_string(trim($data['telefono'] ?? ''));
$email = $conn->real_escape_string(trim($data['email'] ?? ''));
$direccion = $conn->real_escape_string(trim($data['direccion'] ?? ''));

if (empty($cedula) || empty($nombre) || empty($apellido)) {
    echo json_encode(["status" => "error", "message" => "Cédula, nombres y apellidos son obligatorios."]);
    exit;
}

if ($id_cliente > 0) {
    $sql = "UPDATE clientes SET cedula_nit='$cedula', nombre='$nombre', apellido='$apellido', telefono='$telefono', email='$email', direccion='$direccion' WHERE id_cliente=$id_cliente";
} else {
    $sql = "INSERT INTO clientes (cedula_nit, nombre, apellido, telefono, email, direccion) VALUES ('$cedula', '$nombre', '$apellido', '$telefono', '$email', '$direccion')";
}

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Cliente guardado correctamente."]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}
$conn->close();
?>
