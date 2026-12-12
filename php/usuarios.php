<?php
// =========================================================================
// ARCHIVO: php/usuarios.php
// DESCRIPCIÓN: Gestión de usuarios del sistema y asignación de roles
// =========================================================================
header("Content-Type: application/json; charset=UTF-8");
require_once "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $res = $conn->query("SELECT id_usuario, username, nombre_completo, email, rol, DATE_FORMAT(fecha_registro, '%d/%m/%Y') AS fecha_fmt FROM usuarios ORDER BY id_usuario ASC");
    $usuarios = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) $usuarios[] = $row;
    }
    echo json_encode(["status" => "success", "usuarios" => $usuarios]);
    $conn->close();
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$username = $conn->real_escape_string(trim($data['username'] ?? ''));
$nombre_completo = $conn->real_escape_string(trim($data['nombre_completo'] ?? ''));
$email = $conn->real_escape_string(trim($data['email'] ?? ''));
$rol = ($data['rol'] ?? 'Vendedor') === 'Administrador' ? 'Administrador' : 'Vendedor';
$pass = trim($data['password'] ?? '123456');

if (empty($username) || empty($nombre_completo) || empty($email)) {
    echo json_encode(["status" => "error", "message" => "Todos los campos son obligatorios."]);
    exit;
}

// Cifro la contraseña antes de guardarla en MySQL usando BCRYPT
$hash = password_hash($pass, PASSWORD_BCRYPT);
$sql = "INSERT INTO usuarios (username, password_hash, nombre_completo, email, rol) 
        VALUES ('$username', '$hash', '$nombre_completo', '$email', '$rol')";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["status" => "success", "message" => "Usuario creado correctamente."]);
} else {
    echo json_encode(["status" => "error", "message" => "Error: " . $conn->error]);
}
$conn->close();
?>
