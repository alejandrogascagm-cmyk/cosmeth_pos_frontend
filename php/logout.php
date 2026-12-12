<?php
// =========================================================================
// ARCHIVO: php/logout.php
// DESCRIPCIÓN: Cierra y destruye la sesión del usuario en el servidor
// =========================================================================
session_start();
session_destroy();
header("Content-Type: application/json; charset=UTF-8");
echo json_encode(["status" => "success", "mensaje" => "Sesión cerrada correctamente."]);
?>
