<?php
include 'config.php';

// Establecer la conexión a la base de datos
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Verificar si hay errores de conexión
if ($conn->connect_error) {
    http_response_code(500);
    exit;
}

// Ajustar el conjunto de caracteres
$conn->set_charset("utf8mb4");
?>