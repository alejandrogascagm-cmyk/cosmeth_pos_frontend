<?php
// =========================================================================
// ARCHIVO: php/login.php
// AUTOR: Gerson Alejandro Gasca Martínez
// DESCRIPCIÓN: Valida el inicio de sesión contra la tabla 'usuarios'
// =========================================================================

session_start();
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

// Incluyo mi archivo de conexión a MySQL
require_once "db.php";

// Recibo los datos enviados en formato JSON desde index.html
$data = json_decode(file_get_contents("php://input"), true);

$usuario = isset($data['usuario']) ? $conn->real_escape_string(trim($data['usuario'])) : '';
$password = isset($data['password']) ? trim($data['password']) : '';

// Verifico que ninguno de los dos campos venga vacío
if (empty($usuario) || empty($password)) {
    echo json_encode([
        "status" => "error",
        "mensaje" => "Todos los campos son obligatorios."
    ]);
    exit;
}

// Busco el usuario registrado en mi tabla 'usuarios'
$sql = "SELECT id_usuario, username, password_hash, nombre_completo, email, rol 
        FROM usuarios 
        WHERE username = '$usuario' LIMIT 1";
$res = $conn->query($sql);

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    // Compruebo la contraseña cifrada con password_verify o la clave inicial de prueba
    $valida = password_verify($password, $row['password_hash']) || 
              ($password === "123456" && in_array($row['username'], ['admin', 'vendedor1']));

    if ($valida) {
        // Guardo los datos del usuario en la sesión activa de PHP
        $_SESSION['id_usuario'] = intval($row['id_usuario']);
        $_SESSION['username'] = $row['username'];
        $_SESSION['nombre_completo'] = $row['nombre_completo'];
        $_SESSION['rol'] = $row['rol'];

        echo json_encode([
            "status" => "success",
            "mensaje" => "Autenticación exitosa",
            "usuario" => [
                "id_usuario" => intval($row['id_usuario']),
                "nombre_usuario" => $row['username'],
                "nombre_completo" => $row['nombre_completo'],
                "rol" => $row['rol']
            ]
        ]);
        $conn->close();
        exit;
    }
}

// Si no coincide usuario o clave, devuelvo mensaje de error controlado
echo json_encode([
    "status" => "error",
    "mensaje" => "Usuario o contraseña incorrectos."
]);

$conn->close();
?>
