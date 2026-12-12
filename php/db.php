<?php
// =========================================================================
// ARCHIVO: php/db.php
// AUTOR: Gerson Alejandro Gasca Martínez - Ficha 3235887 (SENA ADSO)
// DESCRIPCIÓN: Conexión principal a la base de datos local MySQL en XAMPP
// =========================================================================

// 1. Credenciales del servidor local XAMPP
$host = "localhost";              // Servidor local donde corre Apache y MySQL
$user = "root";                   // Usuario administrador por defecto en XAMPP
$password = "";                   // Contraseña vacía por defecto en entorno local
$database = "cosmeth_stylos_pos"; // Nombre exacto de mi base de datos en phpMyAdmin

// 2. Creo la instancia de conexión usando la clase mysqli orientada a objetos
$conn = new mysqli($host, $user, $password, $database);

// 3. Verifico si ocurre algún fallo al conectar con MySQL
if ($conn->connect_error) {
    header("Content-Type: application/json; charset=UTF-8");
    die(json_encode([
        "status" => "error",
        "mensaje" => "Error de conexión a la base de datos: " . $conn->connect_error
    ]));
}

// 4. Configuro utf8mb4 para que las tildes y la letra ñ se guarden bien
$conn->set_charset("utf8mb4");
?>
